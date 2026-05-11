@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Semua transaksi yang telah diproses')

@section('content')
<div class="card" style="overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:1px solid rgba(217,119,6,0.15);">
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">ID</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Kasir</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Item</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Total</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Metode</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Waktu</th>
                <th style="padding:1rem 1.25rem; text-align:right; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr class="table-row" style="border-bottom:1px solid rgba(217,119,6,0.06);">
                <td style="padding:0.9rem 1.25rem; color:#fbbf24; font-weight:600; font-size:0.85rem;">#{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td style="padding:0.9rem 1.25rem; color:#f5f0eb; font-size:0.85rem;">{{ $trx->user->name ?? '—' }}</td>
                <td style="padding:0.9rem 1.25rem;">
                    <span class="badge badge-amber">{{ $trx->details->count() }} item</span>
                </td>
                <td style="padding:0.9rem 1.25rem; font-weight:700; color:#d97706; font-size:0.9rem;">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                <td style="padding:0.9rem 1.25rem;">
                    <span class="badge" style="background:rgba(99,102,241,0.15); color:#a5b4fc; text-transform:capitalize;">{{ $trx->payment_method }}</span>
                </td>
                <td style="padding:0.9rem 1.25rem; color:#6b5e52; font-size:0.82rem;">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                <td style="padding:0.9rem 1.25rem; text-align:right; display:flex; justify-content:flex-end; gap:0.5rem;">
                    <a href="{{ route('transactions.show', $trx) }}" class="btn-ghost" style="text-decoration:none; font-size:0.78rem;">Detail</a>
                    <a href="{{ route('transactions.receipt', $trx) }}" target="_blank" class="btn-ghost" style="text-decoration:none; font-size:0.78rem;">🖨️ Struk</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:3rem; text-align:center; color:#4a3a2a;">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($transactions->hasPages())
    <div style="padding:1rem 1.25rem; border-top:1px solid rgba(217,119,6,0.1);">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
