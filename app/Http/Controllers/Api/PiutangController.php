<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembayaranRequest;
use App\Http\Resources\PiutangResource;
use App\Models\PiutangPelanggan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * PiutangController, piutang pelanggan ke toko.
 * Lahir otomatis dari transaksi kredit,
 * di sini tempat melihat dan menerima cicilannya.
 */
class PiutangController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', PiutangPelanggan::class);

        $query = PiutangPelanggan::with('transaksi')
            ->orderByDesc('id');

        $status = $request->input('status', 'Belum Lunas');
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        if ($request->filled('cari')) {
            $query->where('pelanggan_nama', 'like',
                '%' . $request->input('cari') . '%');
        }

        return PiutangResource::collection($query->get());
    }

    public function show(PiutangPelanggan $piutang): PiutangResource
    {
        Gate::authorize('view', $piutang);

        return new PiutangResource(
            $piutang->load(['transaksi', 'pembayaran.user'])
        );
    }

    /**
     * POST /api/piutang/{id}/bayar
     * Terima cicilan pelanggan.
     */
    public function bayar(
        PembayaranRequest $request,
        PiutangPelanggan $piutang
    ): PiutangResource {
        Gate::authorize('bayar', $piutang);

        DB::transaction(function () use ($request, $piutang) {
            $piutang = PiutangPelanggan::whereKey($piutang->id)
                ->lockForUpdate()
                ->first();

            if ($piutang->status === 'Lunas') {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => ['Piutang ini sudah lunas.'],
                ]);
            }

            $jumlah = (float) $request->input('jumlah_bayar');

            if ($jumlah > $piutang->sisa_piutang) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => [
                        'Jumlah bayar melebihi sisa piutang Rp '
                        . number_format($piutang->sisa_piutang, 0, ',', '.') . '.',
                    ],
                ]);
            }

            $piutang->pembayaran()->create([
                'tanggal_bayar' => $request->input(
                    'tanggal_bayar', now()->toDateString()
                ),
                'jumlah_bayar' => $jumlah,
                'metode_bayar' => $request->input('metode_bayar'),
                'user_id' => $request->user()->id,
            ]);

            $sisa = $piutang->sisa_piutang - $jumlah;

            $piutang->update([
                'sudah_dibayar' => $piutang->sudah_dibayar + $jumlah,
                'sisa_piutang' => $sisa,
                'status' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
            ]);
        });

        return new PiutangResource(
            $piutang->fresh()->load(['transaksi', 'pembayaran.user'])
        );
    }
}