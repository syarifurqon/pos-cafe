@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan penjualan hari ini')

@section('content')
{{-- Stat Cards --}}
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem; margin-bottom:2rem;">

    {{-- Today Revenue --}}
    <div class="stat-card animate-fadeInUp" style="animation-delay:0s">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <div style="width:44px;height:44px; background:rgba(217,119,6,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </div>
            <span class="badge badge-amber">Hari Ini</span>
        </div>
        <p style="color:#9d8e80; font-size:0.8rem; margin-bottom:0.3rem;">Pendapatan</p>
        <p style="font-size:1.7rem; font-weight:800; color:#f5f0eb;">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
    </div>

    {{-- Today Transactions --}}
    <div class="stat-card animate-fadeInUp" style="animation-delay:0.05s">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <div style="width:44px;height:44px; background:rgba(139,92,246,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <span class="badge" style="background:rgba(139,92,246,0.15); color:#a78bfa;">Hari Ini</span>
        </div>
        <p style="color:#9d8e80; font-size:0.8rem; margin-bottom:0.3rem;">Transaksi</p>
        <p style="font-size:1.7rem; font-weight:800; color:#f5f0eb;">{{ $todayCount }} <span style="font-size:1rem; color:#9d8e80;">order</span></p>
    </div>

    {{-- Total Revenue --}}
    <div class="stat-card animate-fadeInUp" style="animation-delay:0.1s">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <div style="width:44px;height:44px; background:rgba(34,197,94,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
                </svg>
            </div>
            <span class="badge badge-green">All Time</span>
        </div>
        <p style="color:#9d8e80; font-size:0.8rem; margin-bottom:0.3rem;">Total Pendapatan</p>
        <p style="font-size:1.7rem; font-weight:800; color:#f5f0eb;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>

    {{-- Products --}}
    <div class="stat-card animate-fadeInUp" style="animation-delay:0.15s">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <div style="width:44px;height:44px; background:rgba(251,191,36,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </div>
            <span class="badge badge-amber">Total</span>
        </div>
        <p style="color:#9d8e80; font-size:0.8rem; margin-bottom:0.3rem;">Produk Aktif</p>
        <p style="font-size:1.7rem; font-weight:800; color:#f5f0eb;">{{ $productCount }} <span style="font-size:1rem; color:#9d8e80;">item</span></p>
    </div>
</div>

{{-- Chart + Recent Transactions --}}
<div style="display:grid; grid-template-columns:1fr 1.2fr; gap:1.5rem;">

    {{-- Revenue Chart --}}
    <div class="card" style="padding:1.5rem; animate-fadeInUp">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
            <div>
                <h3 style="font-weight:700; color:#f5f0eb;">Penjualan 7 Hari</h3>
                <p style="color:#6b5e52; font-size:0.8rem;">Grafik pendapatan harian</p>
            </div>
        </div>
        <div id="chartContainer" style="height:200px; position:relative; display:flex; align-items:flex-end; gap:8px;">
            @php
                $max = $chartData->max('revenue') ?: 1;
            @endphp
            @foreach($chartData as $point)
            @php $h = $max > 0 ? ($point['revenue'] / $max) * 100 : 0; @endphp
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:0.4rem;">
                <div title="Rp {{ number_format($point['revenue'],0,',','.') }}" style="
                    width:100%; height:{{ max(4, $h) }}%;
                    background: linear-gradient(180deg, #d97706, #92400e);
                    border-radius:4px 4px 0 0;
                    transition: opacity 0.2s;
                    cursor:pointer;
                " onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'"></div>
                <span style="color:#4a3a2a; font-size:0.65rem; white-space:nowrap;">{{ $point['date'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="card" style="padding:1.5rem;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
            <div>
                <h3 style="font-weight:700; color:#f5f0eb;">Transaksi Terbaru</h3>
                <p style="color:#6b5e52; font-size:0.8rem;">5 transaksi terakhir</p>
            </div>
            <a href="{{ route('transactions.index') }}" style="color:#d97706; font-size:0.8rem; text-decoration:none; font-weight:500;">Lihat Semua →</a>
        </div>
        <div style="display:flex; flex-direction:column; gap:0.75rem;">
            @forelse($recentTransactions as $trx)
            <a href="{{ route('transactions.show', $trx->id) }}" style="
                display:flex; align-items:center; justify-content:space-between;
                padding:0.75rem 1rem;
                background:#251e18;
                border-radius:0.75rem;
                text-decoration:none;
                border:1px solid rgba(217,119,6,0.1);
                transition:all 0.2s;
            " onmouseover="this.style.borderColor='rgba(217,119,6,0.35)'" onmouseout="this.style.borderColor='rgba(217,119,6,0.1)'">
                <div>
                    <p style="font-size:0.85rem; font-weight:600; color:#f5f0eb;">#{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p style="font-size:0.75rem; color:#6b5e52;">{{ $trx->created_at->format('d M, H:i') }}</p>
                </div>
                <div style="text-align:right;">
                    <p style="font-size:0.9rem; font-weight:700; color:#d97706;">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                    <span class="badge badge-green" style="font-size:0.65rem;">{{ $trx->status }}</span>
                </div>
            </a>
            @empty
            <div style="text-align:center; padding:2rem; color:#4a3a2a;">
                <p>Belum ada transaksi</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
