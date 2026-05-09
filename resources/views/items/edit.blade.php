@extends('layouts.app')
@section('title', 'Edit Barang')
@section('header', 'Edit Barang')
@section('content')
<div class="max-w-2xl mx-auto slide-up">
    <div class="glass rounded-2xl p-6">
        <h3 class="text-lg font-semibold mb-6 flex items-center gap-2"><i data-lucide="pencil" class="w-5 h-5 text-yellow-500"></i> Edit Barang: {{ $item->name }}</h3>
        <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium mb-1">Nama</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">@error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium mb-1">Kode</label><input type="text" name="code" value="{{ old('code', $item->code) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">@error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium mb-1">Kategori</label><select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"><option value="">Pilih</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $item->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium mb-1">Stok</label><input type="number" name="stock" value="{{ old('stock', $item->stock) }}" min="0" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            </div>
            <div><label class="block text-sm font-medium mb-1">Kondisi</label><select name="condition_status" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"><option value="baik" {{ old('condition_status', $item->condition_status) === 'baik' ? 'selected' : '' }}>Baik</option><option value="rusak_ringan" {{ old('condition_status', $item->condition_status) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option><option value="rusak_berat" {{ old('condition_status', $item->condition_status) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option></select></div>
            <div x-data="{ preview: null }">
                <label class="block text-sm font-medium mb-1">Gambar</label>
                @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" class="w-24 h-24 object-cover rounded-xl mb-2">@endif
                <input type="file" name="image" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-600">
                <img x-show="preview" :src="preview" class="mt-3 w-32 h-32 object-cover rounded-xl">
            </div>
            <div><label class="block text-sm font-medium mb-1">Deskripsi</label><textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">{{ old('description', $item->description) }}</textarea></div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-ripple px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm shadow-lg shadow-blue-500/25">Update</button>
                <a href="{{ route('items.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
