@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('page-subtitle', 'Ubah informasi kategori')

@section('content')
<div style="max-width:520px;">
    <div class="card" style="padding:2rem;">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf @method('PUT')
            <div style="margin-bottom:1.25rem;">
                <label class="form-label" for="name">Nama Kategori <span style="color:#f87171;">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="form-input @error('name') border-red-500 @enderror" required>
                @error('name') <p style="color:#f87171; font-size:0.8rem; margin-top:0.3rem;">{{ $message }}</p> @enderror
            </div>
            <div style="margin-bottom:1.75rem;">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-input">{{ old('description', $category->description) }}</textarea>
            </div>
            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn-primary">Perbarui</button>
                <a href="{{ route('categories.index') }}" class="btn-ghost" style="text-decoration:none;">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
