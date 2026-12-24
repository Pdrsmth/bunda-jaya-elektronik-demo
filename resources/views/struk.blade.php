<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $transaksi->nomor }}</title>
    <style>
        body { font-family: monospace; width: 72mm; margin: 0 auto; padding: 8px; color: #111827; }
        h1 { font-size: 16px; text-align: center; margin: 0; }
        .tengah { text-align: center; }
        .garis { border-top: 1px dashed #111827; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        td { padding: 2px 0; vertical-align: top; }
        .kanan { text-align: right; }
        .tebal { font-weight: bold; }
        @media print { button, a { display: none; } }
    </style>
</head>
<body>
    <h1>Bunda Jaya Elektronik</h1>
    <div class="tengah">Struk Penjualan</div>
    <div class="garis"></div>
    <table>
        <tr><td>Nomor</td><td class="kanan">{{ $transaksi->nomor }}</td></tr>
        <tr><td>Waktu</td><td class="kanan">{{ $transaksi->tanggal->translatedFormat('j M Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td class="kanan">{{ $transaksi->kasir->name }}</td></tr>
    </table>
    <div class="garis"></div>
    <table>
        @foreach ($transaksi->detail as $detail)
            <tr>
                <td>{{ $detail->barang->nama }}<br>{{ $detail->jumlah }} x Rp{{ number_format((float) $detail->harga_jual, 0, ',', '.') }}</td>
                <td class="kanan">Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <div class="garis"></div>
    <table>
        <tr><td>Subtotal</td><td class="kanan">Rp{{ number_format((float) $transaksi->subtotal, 0, ',', '.') }}</td></tr>
        @if ((float) $transaksi->diskon_amount > 0)
            <tr><td>Diskon</td><td class="kanan">-Rp{{ number_format((float) $transaksi->diskon_amount, 0, ',', '.') }}</td></tr>
        @endif
        <tr class="tebal"><td>Total</td><td class="kanan">Rp{{ number_format((float) $transaksi->total, 0, ',', '.') }}</td></tr>
        <tr><td>{{ $transaksi->metode_bayar }}</td><td class="kanan">Rp{{ number_format((float) $transaksi->jumlah_bayar, 0, ',', '.') }}</td></tr>
        @if ((float) $transaksi->kembalian > 0)
            <tr><td>Kembalian</td><td class="kanan">Rp{{ number_format((float) $transaksi->kembalian, 0, ',', '.') }}</td></tr>
        @endif
        @if ($transaksi->piutang)
            <tr><td>Pelanggan</td><td class="kanan">{{ $transaksi->piutang->pelanggan_nama }}</td></tr>
            <tr><td>Sisa Piutang</td><td class="kanan">Rp{{ number_format((float) $transaksi->piutang->sisa_piutang, 0, ',', '.') }}</td></tr>
        @endif
    </table>
    <div class="garis"></div>
    <div class="tengah">Terima kasih sudah belanja</div>
    
    <p class="tengah">
    <button onclick="window.print()">Cetak Struk</button>
    <a href="/admin/pos-kasir" style="display:inline-block;margin-left:8px;padding:4px 12px;border:1px solid #333;border-radius:6px;color:#111;text-decoration:none">Kembali ke POS</a>
</p>
</body>
</html>