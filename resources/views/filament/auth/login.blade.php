<x-filament-panels::page.simple>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));border-radius:16px;overflow:hidden;background:#0B1120;color:#F8FAFC">
        <div style="background:linear-gradient(160deg,#111827,#1E293B 55%,#312E81);padding:32px;min-height:360px;display:flex;flex-direction:column;justify-content:space-between">
            <div>
                <div style="width:56px;height:56px;background:#4F46E5;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;margin-bottom:18px">B</div>
                <div style="font-size:28px;font-weight:800;line-height:1.2">Bunda Jaya<br>Elektronik</div>
                <div style="color:#C7D2FE;font-size:13px;margin-top:10px">Pembukuan, kasir, stok, hutang, dan piutang dalam satu tempat.</div>
            </div>
            <div style="font-size:12px;color:#94A3B8">POS Kasir · Stok Barang · Laporan Owner</div>
        </div>

        <div style="padding:32px">
            <h1 style="font-size:24px;font-weight:800;margin:0">Selamat datang</h1>
            <p style="font-size:13px;color:#94A3B8;margin:6px 0 24px">Masuk dengan akun toko lu.</p>

            <form wire:submit="authenticate">
                {{ $this->form }}

                <x-filament::button type="submit" style="width:100%;margin-top:18px">
                    Masuk
                </x-filament::button>
            </form>

            <div style="font-size:11px;color:#64748B;text-align:center;margin-top:16px">Akun dibuat oleh Admin toko</div>
        </div>
    </div>
</x-filament-panels::page.simple>