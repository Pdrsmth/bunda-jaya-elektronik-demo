<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembelianRequest;
use App\Http\Resources\PembelianResource;
use App\Models\Barang;
use App\Models\HutangSupplier;
use App\Models\Pembelian;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * PembelianController, barang masuk dari supplier.
 *
 * Satu pembelian menyentuh banyak tabel sekaligus:
 * header pembelian, baris detail, stok barang,
 * dan catatan hutang kalau belum lunas.
 * Semua dibungkus database transaction:
 * berhasil semua, atau batal semua.
 */
class PembelianController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Pembelian::class);

        return PembelianResource::collection(
            Pembelian::with(['supplier', 'user', 'detail.barang'])
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->limit(200)
                ->get()
        );
    }

    public function show(Pembelian $pembelian): PembelianResource
    {
        Gate::authorize('view', $pembelian);

        return new PembelianResource(
            $pembelian->load(['supplier', 'user', 'detail.barang'])
        );
    }

    public function store(PembelianRequest $request): JsonResponse
    {
        Gate::authorize('create', Pembelian::class);

        $data = $request->validated();

        // Idempotency: klik simpan dua kali atau jaringan
        // putus lalu kirim ulang tidak boleh jadi dua pembelian.
        if (! empty($data['idempotency_key'])) {
            $lama = Pembelian::where('idempotency_key', $data['idempotency_key'])
                ->first();

            if ($lama) {
                return (new PembelianResource(
                    $lama->load(['supplier', 'user', 'detail.barang'])
                ))->response();
            }
        }

        $pembelian = DB::transaction(function () use ($data, $request) {
            $total = collect($data['items'])
                ->sum(fn ($item) => $item['jumlah'] * $item['harga_beli']);

            $pembelian = Pembelian::create([
                // Nomor sementara, diganti nomor final dari ID
                // setelah barisnya lahir. Cara ini anti duplikat.
                'nomor' => 'BUY-TMP-' . bin2hex(random_bytes(4)),
                'tanggal' => $data['tanggal'],
                'supplier_id' => $data['supplier_id'],
                'total' => $total,
                'status_bayar' => $data['status_bayar'],
                // Lunas tidak punya jatuh tempo,
                // hutang tidak punya metode bayar.
                'metode_bayar' => $data['status_bayar'] === 'Lunas'
                    ? $data['metode_bayar'] : null,
                'jatuh_tempo' => $data['status_bayar'] === 'Hutang'
                    ? $data['jatuh_tempo'] : null,
                'user_id' => $request->user()->id,
                'idempotency_key' => $data['idempotency_key'] ?? null,
            ]);

            $pembelian->update([
                'nomor' => 'BUY-'
                    . str_replace('-', '', $data['tanggal'])
                    . '-'
                    . str_pad($pembelian->id, 4, '0', STR_PAD_LEFT),
            ]);

            foreach ($data['items'] as $item) {
                $pembelian->detail()->create([
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $item['jumlah'] * $item['harga_beli'],
                ]);

                // Stok naik sejumlah barang yang masuk.
                Barang::whereKey($item['barang_id'])
                    ->increment('stok', $item['jumlah']);
            }

            // Belum lunas, catatan hutang lahir otomatis.
            if ($data['status_bayar'] === 'Hutang') {
                HutangSupplier::create([
                    'pembelian_id' => $pembelian->id,
                    'supplier_id' => $data['supplier_id'],
                    'total_hutang' => $total,
                    'sudah_dibayar' => 0,
                    'sisa_hutang' => $total,
                    'jatuh_tempo' => $data['jatuh_tempo'],
                    'status' => 'Belum Lunas',
                ]);
            }

            return $pembelian;
        });

        return (new PembelianResource(
            $pembelian->load(['supplier', 'user', 'detail.barang'])
        ))->response()->setStatusCode(201);
    }
}