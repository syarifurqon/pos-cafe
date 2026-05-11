<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }} — Vibe Cafe</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #111;
            background: #fff;
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        .receipt {
            width: 280px;
            padding: 16px 12px;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #999; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .total-row { display: flex; justify-content: space-between; font-size: 14px; font-weight: bold; margin: 4px 0; }
        .logo { font-size: 18px; font-weight: bold; letter-spacing: 2px; margin-bottom: 2px; }
        .tagline { font-size: 10px; color: #555; }
        .item-name { max-width: 160px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            @page { margin: 0; size: 80mm auto; }
        }
    </style>
</head>
<body>
<div class="receipt">
    {{-- Header --}}
    <div class="center" style="margin-bottom:12px;">
        <p class="logo">☕ VIBE CAFE</p>
        <p class="tagline">Your Daily Coffee Escape</p>
        <p class="tagline">Jl. Kopi No. 1, Jakarta</p>
        <p class="tagline">Telp: 0812-3456-7890</p>
    </div>

    <div class="divider"></div>

    {{-- Transaction Info --}}
    <div class="row">
        <span>No. Struk</span>
        <span class="bold">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</span>
    </div>
    <div class="row">
        <span>Tanggal</span>
        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="row">
        <span>Kasir</span>
        <span>{{ $transaction->user->name ?? '-' }}</span>
    </div>
    <div class="row">
        <span>Pembayaran</span>
        <span style="text-transform:capitalize;">{{ $transaction->payment_method }}</span>
    </div>

    <div class="divider"></div>

    {{-- Items --}}
    @foreach($transaction->details as $detail)
    <div style="margin: 5px 0;">
        <p class="bold item-name">{{ $detail->product->name ?? 'Produk dihapus' }}</p>
        <div class="row">
            <span style="padding-left:8px;">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="divider"></div>

    {{-- Totals --}}
    <div class="total-row">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
    </div>
    <div class="row">
        <span>Dibayar</span>
        <span>Rp {{ number_format($transaction->amount_tendered, 0, ',', '.') }}</span>
    </div>
    <div class="row bold">
        <span>Kembali</span>
        <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    {{-- Footer --}}
    <div class="center" style="margin-top:12px; font-size:11px; color:#555; line-height:1.7;">
        <p>Terima kasih telah berkunjung!</p>
        <p>Semoga harimu menyenangkan ☕</p>
        <p style="margin-top:8px; font-size:10px;">Simpan struk ini sebagai bukti pembayaran</p>
    </div>
</div>

<script>
    window.onload = function() { window.print(); }
</script>
</body>
</html>
