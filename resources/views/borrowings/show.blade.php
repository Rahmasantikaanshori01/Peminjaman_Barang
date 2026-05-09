@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('header', 'Detail Peminjaman')
@section('content')
<div class="max-w-3xl mx-auto slide-up space-y-6">
    <div class="glass rounded-2xl p-6">
        <div class="flex justify-between items-start mb-6">
            <h3 class="text-lg font-semibold flex items-center gap-2"><i data-lucide="file-text" class="w-5 h-5 text-blue-500"></i> Peminjaman #{{ $borrowing->id }}</h3>
            @if($borrowing->status==='dipinjam')<span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">Dipinjam</span>
            @elseif($borrowing->status==='dikembalikan')<span class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">Dikembalikan</span>
            @else<span class="px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">Terlambat</span>@endif
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><span class="text-gray-500">Peminjam:</span><p class="font-medium mt-0.5">{{ $borrowing->user->name }}</p></div>
            <div><span class="text-gray-500">Email:</span><p class="font-medium mt-0.5">{{ $borrowing->user->email }}</p></div>
            <div><span class="text-gray-500">Tanggal Pinjam:</span><p class="font-medium mt-0.5">{{ $borrowing->borrow_date->format('d F Y') }}</p></div>
            <div><span class="text-gray-500">Tanggal Kembali:</span><p class="font-medium mt-0.5">{{ $borrowing->return_date->format('d F Y') }}</p></div>
            <div class="col-span-2"><span class="text-gray-500">Catatan:</span><p class="mt-0.5">{{ $borrowing->note ?? '-' }}</p></div>
        </div>
        <h4 class="font-semibold mb-3">Barang Dipinjam</h4>
        <table class="w-full text-sm">
            <thead><tr class="border-b border-gray-200 dark:border-white/10"><th class="text-left py-2 px-3 font-medium text-gray-500">#</th><th class="text-left py-2 px-3 font-medium text-gray-500">Barang</th><th class="text-left py-2 px-3 font-medium text-gray-500">Kategori</th><th class="text-left py-2 px-3 font-medium text-gray-500">Qty</th></tr></thead>
            <tbody>
            @foreach($borrowing->details as $d)
            <tr class="border-b border-gray-100 dark:border-white/5"><td class="py-2 px-3">{{ $loop->iteration }}</td><td class="py-2 px-3 font-medium">{{ $d->item->name }}</td><td class="py-2 px-3">{{ $d->item->category->name ?? '-' }}</td><td class="py-2 px-3">{{ $d->qty }}</td></tr>
            @endforeach
            </tbody>
        </table>

        @if($borrowing->returnRecord)
        <div class="mt-6 p-4 rounded-xl bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20">
            <h4 class="font-semibold text-green-700 dark:text-green-400 mb-2 flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4"></i> Sudah Dikembalikan</h4>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div><span class="text-gray-500">Tgl Kembali:</span> {{ $borrowing->returnRecord->return_date->format('d/m/Y') }}</div>
                <div><span class="text-gray-500">Kondisi:</span> {{ ucfirst(str_replace('_',' ',$borrowing->returnRecord->condition_after_return)) }}</div>
                <div><span class="text-gray-500">Denda:</span> Rp {{ number_format($borrowing->returnRecord->fine, 0, ',', '.') }}</div>
                <div><span class="text-gray-500">Catatan:</span> {{ $borrowing->returnRecord->note ?? '-' }}</div>
            </div>
        </div>
        @endif
    </div>
    <div class="flex gap-3">
        @if($borrowing->status !== 'dikembalikan')
        <a href="{{ route('returns.create', ['borrowing_id' => $borrowing->id]) }}" class="btn-ripple px-4 py-2.5 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 text-white font-medium text-sm shadow-lg flex items-center gap-2"><i data-lucide="undo-2" class="w-4 h-4"></i> Kembalikan</a>
        @endif
        <a href="{{ route('borrowings.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition">Kembali</a>
    </div>
</div>
@endsection
