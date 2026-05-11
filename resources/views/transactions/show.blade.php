@extends('layouts.app')
@section('title', 'Detail Transaksi #' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT))
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', '#' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div style="max-width:680px;">
    <div style="display:grid; gap:1.25rem;">

        {{-- Info Header --}}
        <div class="card" style="padding:1.5rem; display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.25rem;">
            <div>
                <p class="form-label">ID Transaksi</p>
                <p style="color:#fbbf24; font-weight:700; font-size:1.1rem;">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div>
                <p class="form-label">Kasir</p>
                <p style="color:#f5f0eb; font-weight:600;">{{ $transaction->user->name ?? '—' }}</p>
            </div>
            <div>
                <p class="form-label">Waktu</p>
                <p style="color:#f5f0eb; font-weight:600;">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="form-label">Metode Bayar</p>
                <span class="badge" style="background:rgba(99,102,241,0.15); color:#a5b4fc; text-transform:capitalize;">{{ $transaction->payment_method }}</span>
            </div>
            <div>
                <p class="form-label">Uang Diterima</p>
                <p style="color:#f5f0eb; font-weight:600;">Rp {{ number_format($transaction->amount_tendered, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="form-label">Kembalian</p>
                <p style="color:#4ade80; font-weight:700;">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Item List --}}
        <div class="card" style="overflow:hidden;">
            <div style="padding:1rem 1.25rem; border-bottom:1px solid rgba(217,119,6,0.12);">
                <h3 style="font-weight:700; color:#f5f0eb;">Item Pesanan</h3>
            </div>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid rgba(217,119,6,0.1);">
                        <th style="padding:0.75rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600;">Produk</th>
                        <th style="padding:0.75rem 1.25rem; text-align:center; color:#6b5e52; font-size:0.78rem; font-weight:600;">Qty</th>
                        <th style="padding:0.75rem 1.25rem; text-align:right; color:#6b5e52; font-size:0.78rem; font-weight:600;">Harga</th>
                        <th style="padding:0.75rem 1.25rem; text-align:right; color:#6b5e52; font-size:0.78rem; font-weight:600;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $detail)
                    <tr style="border-bottom:1px solid rgba(217,119,6,0.06);">
                        <td style="padding:0.75rem 1.25rem; color:#f5f0eb; font-size:0.9rem;">{{ $detail->product->name ?? 'Produk dihapus' }}</td>
                        <td style="padding:0.75rem 1.25rem; text-align:center; color:#9d8e80;">{{ $detail->quantity }}x</td>
                        <td style="padding:0.75rem 1.25rem; text-align:right; color:#9d8e80; font-size:0.85rem;">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td style="padding:0.75rem 1.25rem; text-align:right; color:#d97706; font-weight:600;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="border-top:1px solid rgba(217,119,6,0.2);">
                        <td colspan="3" style="padding:1rem 1.25rem; text-align:right; font-weight:700; color:#f5f0eb;">TOTAL</td>
                        <td style="padding:1rem 1.25rem; text-align:right; font-weight:800; color:#d97706; font-size:1.1rem;">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Actions --}}
        <div style="display:flex; gap:0.75rem;">
            <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank" class="btn-primary" style="text-decoration:none;">🖨️ Cetak Struk</a>
            <a href="{{ route('transactions.index') }}" class="btn-ghost" style="text-decoration:none;">← Kembali</a>
        </div>
    </div>
</div>
@endsection
