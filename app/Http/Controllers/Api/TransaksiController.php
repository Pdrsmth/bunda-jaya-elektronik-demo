<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransaksiRequest;
use App\Http\Resources\TransaksiResource;
use App\Models\Barang;
use App\Models\PembayaranPiutang;
use App\Models\PiutangPelanggan;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * TransaksiController, checkout POS dan histori penjualan.
 *
 * Aturan mainnya:
 * - Harga selalu diambil server dari tabel barang.
 * - Diskon dihitung ulang di server.
 * - Stok dikunci selama checkout, dua kasir bersamaan
 *   tidak bisa menjual barang terakhir yang sama.
 * - Kredit melahirkan piutang, uang muka tercatat
 *   sebagai pembayaran pertama.
 * - Semua dibungkus database transaction.
 */
class TransaksiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Transaksi::with(['kasir', 'detail.barang', 'piutang'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        // Filter histori: rentang tanggal, kasir, metode bayar.
        if ($request->filled('date_from')) {
            $query->whereDate('tanggal', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('tanggal', '<=', $request->input('date_to'));
        }
        if ($request->filled('kasir_id')) {
            $query->where('kasir_id', $request->input('kasir_id'));
        }
        if ($request->filled('metode_bayar')) {
            $query->where('metode_bayar', $request->input('metode_bayar'));
        }

        return TransaksiResource::collection(
            $query->limit(500)->get()
        );
    }

    public function show(Transaksi $transaksi): TransaksiResource
    {
        return new TransaksiResource(
            $transaksi->load(['kasir', 'detail.barang', 'piutang'])
        );
    }

    public function store(TransaksiRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Klik checkout dua kali tidak boleh jadi dua transaksi.
        if (! empty($data['idempotency_key'])) {
            $lama = Transaksi::where('idempotency_key', $data['idempotency_key'])
                ->first();

            if ($lama) {
                return (new TransaksiResource(
                    $lama->load(['kasir', 'detail.barang', 'piutang'])
                ))->response();
            }
        }

        // Barang yang sama di keranjang digabung dulu,
        // supaya cek stoknya kumulatif, bukan per baris.
        $items = collect($data['items'])
            ->groupBy('barang_id')
            ->map(fn ($grup, $barangId) => [
                'barang_id' => (int) $barangId,
                'jumlah' => $grup->sum('jumlah'),
            ])
            ->values();

        $transaksi = DB::transaction(function () use ($data, $items, $request) {
            // Kunci baris barang selama checkout.
            $barangList = Barang::whereIn('id', $items->pluck('barang_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            foreach ($items as $item) {
                $barang = $barangList[$item['barang_id']];

                if ($barang->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "Stok barang {$barang->nama} tidak cukup. Tersedia: {$barang->stok}",
                        ],
                    ]);
                }

                $subtotal += $barang->harga_jual * $item['jumlah'];
            }

            // Diskon dihitung server, bukan dipercaya dari frontend.
            $diskonTipe = $data['diskon_tipe'] ?? null;
            $diskonNilai = (float) ($data['diskon_nilai'] ?? 0);

            if ($diskonTipe === 'Persen') {
                if ($diskonNilai > 100) {
                    throw ValidationException::withMessages([
                        'diskon_nilai' => ['Diskon persen harus antara 0 sampai 100%.'],
                    ]);
                }
                $diskonAmount = $subtotal * $diskonNilai / 100;
            } elseif ($diskonTipe === 'Nominal') {
                $diskonAmount = $diskonNilai;
            } else {
                $diskonTipe = null;
                $diskonNilai = 0;
                $diskonAmount = 0;
            }

            if ($diskonAmount > $subtotal) {
                throw ValidationException::withMessages([
                    'diskon_nilai' => ['Diskon tidak boleh melebihi subtotal.'],
                ]);
            }

            $total = $subtotal - $diskonAmount;
            $metode = $data['metode_bayar'];
            $jumlahBayar = (float) ($data['jumlah_bayar'] ?? 0);
            $kembalian = 0;
            $uangMuka = 0;

            if ($metode === 'Kredit') {
                $uangMuka = (float) ($data['uang_muka'] ?? 0);

                if ($uangMuka > $total) {
                    throw ValidationException::withMessages([
                        'uang_muka' => ['Uang muka tidak boleh melebihi total transaksi.'],
                    ]);
                }

                $jumlahBayar = $uangMuka;
            } elseif ($metode === 'Tunai') {
                if ($jumlahBayar < $total) {
                    throw ValidationException::withMessages([
                        'jumlah_bayar' => ['Jumlah bayar kurang dari total.'],
                    ]);
                }
                $kembalian = $jumlahBayar - $total;
            } else {
                // Transfer dan QRIS harus tepat, tidak ada kembalian.
                if (abs($jumlahBayar - $total) > 0.01) {
                    throw ValidationException::withMessages([
                        'jumlah_bayar' => ["Untuk pembayaran {$metode}, jumlah bayar harus tepat sama dengan total."],
                    ]);
                }
            }

            $transaksi = Transaksi::create([
                'nomor' => 'TRX-TMP-' . bin2hex(random_bytes(4)),
                'tanggal' => now(),
                'kasir_id' => $request->user()->id,
                'subtotal' => $subtotal,
                'diskon_tipe' => $diskonTipe,
                'diskon_nilai' => $diskonNilai,
                'diskon_amount' => $diskonAmount,
                'total' => $total,
                'metode_bayar' => $metode,
                'jumlah_bayar' => $jumlahBayar,
                'kembalian' => $kembalian,
                'idempotency_key' => $data['idempotency_key'] ?? null,
            ]);

            $transaksi->update([
                'nomor' => 'TRX-' . now()->format('Ymd') . '-'
                    . str_pad($transaksi->id, 4, '0', STR_PAD_LEFT),
            ]);

            foreach ($items as $item) {
                $barang = $barangList[$item['barang_id']];

                $transaksi->detail()->create([
                    'barang_id' => $barang->id,
                    'jumlah' => $item['jumlah'],
                    'harga_jual' => $barang->harga_jual,
                    'harga_beli' => $barang->harga_beli,
                    'subtotal' => $barang->harga_jual * $item['jumlah'],
                ]);

                $barang->decrement('stok', $item['jumlah']);
            }

            // Kredit, piutang pelanggan lahir otomatis.
            if ($metode === 'Kredit') {
                $sisa = $total - $uangMuka;

                $piutang = PiutangPelanggan::create([
                    'transaksi_id' => $transaksi->id,
                    'pelanggan_nama' => $data['pelanggan_nama'],
                    'pelanggan_kontak' => $data['pelanggan_kontak'],
                    'total_piutang' => $total,
                    'uang_muka' => $uangMuka,
                    'sudah_dibayar' => $uangMuka,
                    'sisa_piutang' => $sisa,
                    'status' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
                ]);

                // Uang muka tercatat sebagai pembayaran pertama.
                if ($uangMuka > 0) {
                    PembayaranPiutang::create([
                        'piutang_id' => $piutang->id,
                        'tanggal_bayar' => now()->toDateString(),
                        'jumlah_bayar' => $uangMuka,
                        'metode_bayar' => $data['dp_metode_bayar'] ?? 'Tunai',
                        'user_id' => $request->user()->id,
                    ]);
                }
            }

            return $transaksi;
        });

        return (new TransaksiResource(
            $transaksi->load(['kasir', 'detail.barang', 'piutang'])
        ))->response()->setStatusCode(201);
    }
}