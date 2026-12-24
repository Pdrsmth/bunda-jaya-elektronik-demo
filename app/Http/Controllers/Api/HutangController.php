<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembayaranRequest;
use App\Http\Resources\HutangResource;
use App\Models\HutangSupplier;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * HutangController, hutang toko ke supplier.
 * Lahir otomatis dari pembelian hutang,
 * di sini tempat melihat dan membayarnya.
 */
class HutangController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', HutangSupplier::class);

        $query = HutangSupplier::with(['supplier', 'pembelian'])
            ->orderBy('jatuh_tempo');

        // Secara bawaan tampilkan yang belum lunas saja.
        // Minta ?status=Lunas atau ?status=semua untuk lainnya.
        $status = $request->input('status', 'Belum Lunas');
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        return HutangResource::collection($query->get());
    }

    public function show(HutangSupplier $hutang): HutangResource
    {
        Gate::authorize('view', $hutang);

        return new HutangResource(
            $hutang->load(['supplier', 'pembelian', 'pembayaran.user'])
        );
    }

    /**
     * POST /api/hutang/{id}/bayar
     * Bayar cicilan. Tidak boleh melebihi sisa,
     * status berubah Lunas sendiri saat sisa nol.
     */
    public function bayar(
        PembayaranRequest $request,
        HutangSupplier $hutang
    ): HutangResource {
        Gate::authorize('bayar', $hutang);

        DB::transaction(function () use ($request, $hutang) {
            // Kunci barisnya, dua pembayaran bersamaan
            // tidak boleh sama-sama lolos cek sisa.
            $hutang = HutangSupplier::whereKey($hutang->id)
                ->lockForUpdate()
                ->first();

            if ($hutang->status === 'Lunas') {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => ['Hutang ini sudah lunas.'],
                ]);
            }

            $jumlah = (float) $request->input('jumlah_bayar');

            if ($jumlah > $hutang->sisa_hutang) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => [
                        'Jumlah bayar melebihi sisa hutang Rp '
                        . number_format($hutang->sisa_hutang, 0, ',', '.') . '.',
                    ],
                ]);
            }

            $hutang->pembayaran()->create([
                'tanggal_bayar' => $request->input(
                    'tanggal_bayar', now()->toDateString()
                ),
                'jumlah_bayar' => $jumlah,
                'metode_bayar' => $request->input('metode_bayar'),
                'user_id' => $request->user()->id,
            ]);

            $sisa = $hutang->sisa_hutang - $jumlah;

            $hutang->update([
                'sudah_dibayar' => $hutang->sudah_dibayar + $jumlah,
                'sisa_hutang' => $sisa,
                'status' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
            ]);
        });

        return new HutangResource(
            $hutang->fresh()->load(['supplier', 'pembelian', 'pembayaran.user'])
        );
    }
}