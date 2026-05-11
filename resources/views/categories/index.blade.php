@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')
@section('page-subtitle', 'Kelola kategori menu cafe')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
    <p style="color:#6b5e52; font-size:0.9rem;">Total: <strong style="color:#d97706;">{{ $categories->total() }}</strong> kategori</p>
    <a href="{{ route('categories.create') }}" class="btn-primary" style="text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Kategori
    </a>
</div>

<div class="card" style="overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:1px solid rgba(217,119,6,0.15);">
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">#</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Nama</th>
                <th style="padding:1rem 1.25rem; text-align:left; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Deskripsi</th>
                <th style="padding:1rem 1.25rem; text-align:center; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Produk</th>
                <th style="padding:1rem 1.25rem; text-align:right; color:#6b5e52; font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $i => $cat)
            <tr class="table-row" style="border-bottom:1px solid rgba(217,119,6,0.06);">
                <td style="padding:1rem 1.25rem; color:#4a3a2a; font-size:0.85rem;">{{ $categories->firstItem() + $i }}</td>
                <td style="padding:1rem 1.25rem;">
                    <span style="font-weight:600; color:#f5f0eb;">{{ $cat->name }}</span>
                </td>
                <td style="padding:1rem 1.25rem; color:#6b5e52; font-size:0.85rem;">{{ $cat->description ?: '—' }}</td>
                <td style="padding:1rem 1.25rem; text-align:center;">
                    <span class="badge badge-amber">{{ $cat->products_count }}</span>
                </td>
                <td style="padding:1rem 1.25rem; text-align:right; display:flex; justify-content:flex-end; gap:0.5rem;">
                    <a href="{{ route('categories.edit', $cat) }}" class="btn-ghost" style="text-decoration:none; font-size:0.8rem;">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:3rem; text-align:center; color:#4a3a2a;">Belum ada kategori.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
    <div style="padding:1rem 1.25rem; border-top:1px solid rgba(217,119,6,0.1);">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
