@extends('layouts.app')
@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Ubah informasi menu')

@section('content')
<div style="max-width:640px;">
    <div class="card" style="padding:2rem;">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                <div style="grid-column:1/-1;">
                    <label class="form-label" for="name">Nama Produk <span style="color:#f87171;">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label" for="category_id">Kategori <span style="color:#f87171;">*</span></label>
                    <select id="category_id" name="category_id" class="form-input" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="price">Harga (Rp) <span style="color:#f87171;">*</span></label>
                    <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" class="form-input" min="0" required>
                </div>
                <div>
                    <label class="form-label" for="stock">Stok</label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-input" min="0" required>
                </div>
                <div style="grid-column:1/-1;">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-input">{{ old('description', $product->description) }}</textarea>
                </div>
                <div style="grid-column:1/-1;">
                    <label class="form-label">Foto Produk</label>
                    @if($product->image)
                    <div style="margin-bottom:0.75rem;">
                        <img src="{{ Storage::url($product->image) }}" style="height:120px; border-radius:0.5rem; object-fit:cover; border:1px solid rgba(217,119,6,0.2);">
                        <p style="color:#6b5e52; font-size:0.75rem; margin-top:0.3rem;">Foto saat ini. Upload baru untuk mengganti.</p>
                    </div>
                    @endif
                    <div style="border:2px dashed rgba(217,119,6,0.25); border-radius:0.75rem; padding:1.5rem; text-align:center; cursor:pointer;" onclick="document.getElementById('image').click()">
                        <p style="color:#6b5e52; font-size:0.85rem;">Klik untuk upload foto baru</p>
                        <img id="previewImg" src="" style="display:none; max-height:120px; margin:0.5rem auto 0; border-radius:0.5rem;">
                    </div>
                    <input id="image" type="file" name="image" accept="image/*" style="display:none;" onchange="previewImage(event)">
                </div>
            </div>
            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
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
    reader.onload = ev => {
        const img = document.getElementById('previewImg');
        img.src = ev.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
@endsection
