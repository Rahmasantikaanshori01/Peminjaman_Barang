@extends('layouts.app')
@section('title', 'Detail Barang')
@section('header', 'Detail Barang')
@section('content')
<div class="max-w-3xl mx-auto slide-up">
    <div class="glass rounded-2xl p-6">
        <div class="flex items-start gap-6">
            @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" class="w-40 h-40 object-cover rounded-2xl shadow-lg">
            @else<div class="w-40 h-40 rounded-2xl bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-500/20 dark:to-purple-500/20 flex items-center justify-center"><i data-lucide="image" class="w-16 h-16 text-gray-300"></i></div>@endif
            <div class="flex-1 space-y-3">
                <h2 class="text-2xl font-bold">{{ $item->name }}</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Kode:</span> <span class="font-mono font-medium ml-1">{{ $item->code }}</span></div>
                    <div><span class="text-gray-500">Kategori:</span> <span class="font-medium ml-1">{{ $item->category->name }}</span></div>
                    <div><span class="text-gray-500">Stok:</span> <span class="font-bold text-lg ml-1">{{ $item->stock }}</span></div>
                    <div><span class="text-gray-500">Kondisi:</span> <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $item->condition_status === 'baik' ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst(str_replace('_',' ',$item->condition_status)) }}</span></div>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item->description ?? '-' }}</p>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('items.edit', $item) }}" class="px-4 py-2 rounded-xl bg-yellow-500 text-white text-sm font-medium hover:bg-yellow-600 transition flex items-center gap-2"><i data-lucide="pencil" class="w-4 h-4"></i> Edit</a>
            <a href="{{ route('items.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 dark:border-white/10 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition">Kembali</a>
        </div>
    </div>
</div>
@endsection
