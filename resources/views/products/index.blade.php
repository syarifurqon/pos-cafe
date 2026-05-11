@extends('layouts.app')
@section('title', 'Menu / Produk')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Kelola daftar menu cafe')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
    <p style="color:#6b5e52; font-size:0.9rem;">Total: <strong style="color:#d97706;">{{ $products->total() }}</strong> produk</p>
    <a href="{{ route('products.create') }}" class="btn-primary" style="text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Produk
    </a>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:1.25rem;">
    @forelse($products as $product)
    <div class="card animate-fadeInUp" style="overflow:hidden;">
        <div style="aspect-ratio:16/9; background:#251e18; position:relative; overflow:hidden;">
            @if($product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
            @else
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#251e18,#1c1612);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#4a3a2a" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                </svg>
            </div>
            @endif
        </div>
        <div style="padding:1rem;">
            <p style="font-size:0.7rem; color:#6b5e52; margin-bottom:0.2rem; text-transform:uppercase; letter-spacing:0.06em;">{{ $product->category->name ?? '—' }}</p>
            <p style="font-weight:700; color:#f5f0eb; margin-bottom:0.5rem;">{{ $product->name }}</p>
            <p style="font-size:0.8rem; color:#6b5e52; margin-bottom:0.75rem; line-height:1.5; min-height:2.4rem;">{{ Str::limit($product->description, 55) }}</p>
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.85rem;">
                <span style="font-weight:700; color:#d97706; font-size:1rem;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="{{ $product->stock > 0 ? 'badge-green' : 'badge-red' }} badge" style="font-size:0.7rem;">Stok: {{ $product->stock }}</span>
            </div>
            <div style="display:flex; gap:0.5rem;">
                <a href="{{ route('products.edit', $product) }}" class="btn-ghost" style="flex:1; text-align:center; text-decoration:none; font-size:0.8rem;">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1; text-align:center; padding:3rem; color:#4a3a2a;">Belum ada produk.</div>
    @endforelse
</div>

@if($products->hasPages())
<div style="margin-top:1.5rem;">{{ $products->links() }}</div>
@endif
@endsection
