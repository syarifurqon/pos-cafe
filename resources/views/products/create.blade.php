@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')
@section('page-subtitle', 'Daftarkan menu baru ke sistem')

@section('content')
<div style="max-width:640px;">
    <div class="card" style="padding:2rem;">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                <div style="grid-column:1/-1;">
                    <label class="form-label" for="name">Nama Produk <span style="color:#f87171;">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-input @error('name') border-red-500 @enderror" placeholder="Contoh: Cappuccino" required>
                    @error('name') <p style="color:#f87171; font-size:0.8rem; margin-top:0.3rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="category_id">Kategori <span style="color:#f87171;">*</span></label>
                    <select id="category_id" name="category_id" class="form-input @error('category_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p style="color:#f87171; font-size:0.8rem; margin-top:0.3rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="price">Harga (Rp) <span style="color:#f87171;">*</span></label>
                    <input id="price" type="number" name="price" value="{{ old('price') }}" class="form-input @error('price') border-red-500 @enderror" placeholder="25000" min="0" required>
                    @error('price') <p style="color:#f87171; font-size:0.8rem; margin-top:0.3rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="stock">Stok <span style="color:#f87171;">*</span></label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', 100) }}" class="form-input @error('stock') border-red-500 @enderror" min="0" required>
                </div>
                <div style="grid-column:1/-1;">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-input" placeholder="Deskripsi singkat produk...">{{ old('description') }}</textarea>
                </div>
                <div style="grid-column:1/-1;">
                    <label class="form-label" for="image">Foto Produk</label>
                    <div id="dropzone" style="
                        border: 2px dashed rgba(217,119,6,0.25);
                        border-radius: 0.75rem;
                        padding: 2rem;
                        text-align: center;
                        cursor: pointer;
                        transition: border-color 0.2s;
                    " onclick="document.getElementById('image').click()"
                       onmouseover="this.style.borderColor='rgba(217,119,6,0.5)'"
                       onmouseout="this.style.borderColor='rgba(217,119,6,0.25)'">
                        <div id="dropzoneContent">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#6b5e52" stroke-width="1.5" style="margin:0 auto 0.75rem;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <p style="color:#6b5e52; font-size:0.85rem;">Klik untuk upload foto produk</p>
                            <p style="color:#4a3a2a; font-size:0.75rem; margin-top:0.25rem;">JPG, PNG, WebP — Maks 2MB</p>
                        </div>
                        <img id="previewImg" src="" style="display:none; max-height:140px; border-radius:0.5rem; margin:0 auto;">
                    </div>
                    <input id="image" type="file" name="image" accept="image/*" style="display:none;" onchange="previewImage(event)">
                    @error('image') <p style="color:#f87171; font-size:0.8rem; margin-top:0.3rem;">{{ $message }}</p> @enderror
                </div>
            </div>
            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn-primary">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn-ghost" style="text-decoration:none;">Batal</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
function previewImage(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
        document.getElementById('dropzoneContent').style.display = 'none';
        const img = document.getElementById('previewImg');
        img.src = ev.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
@endsection
