@extends('layouts.app')
@section('title', 'Pengembalian')
@section('header', 'Manajemen Pengembalian')
@section('content')
<div class="space-y-6 slide-up">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div><h2 class="text-xl font-bold">Daftar Pengembalian</h2><p class="text-sm text-gray-500">Riwayat pengembalian barang</p></div>
        <a href="{{ route('returns.create') }}" class="btn-ripple px-4 py-2.5 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 text-white font-medium text-sm shadow-lg shadow-green-500/25 flex items-center gap-2"><i data-lucide="undo-2" class="w-4 h-4"></i> Proses Pengembalian</a>
    </div>
    <div class="glass rounded-2xl p-4">
        <form method="GET" class="flex gap-3">
            <div class="relative flex-1"><i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-white/10 text-sm font-medium transition"><i data-lucide="search" class="w-4 h-4"></i></button>
        </form>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50/50 dark:bg-white/5"><th class="text-left py-3 px-4 font-medium text-gray-500">#</th><th class="text-left py-3 px-4 font-medium text-gray-500">Peminjam</th><th class="text-left py-3 px-4 font-medium text-gray-500">Barang</th><th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Kembali</th><th class="text-left py-3 px-4 font-medium text-gray-500">Kondisi</th><th class="text-left py-3 px-4 font-medium text-gray-500">Denda</th><th class="text-left py-3 px-4 font-medium text-gray-500">Catatan</th></tr></thead>
            <tbody>
            @forelse($returns as $r)
            <tr class="border-t border-gray-100 dark:border-white/5 hover:bg-gray-50/50 dark:hover:bg-white/5 transition">
                <td class="py-3 px-4">{{ $loop->iteration + ($returns->currentPage()-1) * $returns->perPage() }}</td>
                <td class="py-3 px-4 font-medium">{{ $r->borrowing->user->name ?? '-' }}</td>
                <td class="py-3 px-4"><div>@foreach($r->borrowing->details as $d)<span class="inline-block px-2 py-0.5 rounded-lg bg-gray-100 dark:bg-white/10 text-xs mr-1 mb-1">{{ $d->item->name ?? '-' }} ({{ $d->qty }})</span>@endforeach</div></td>
                <td class="py-3 px-4">{{ $r->return_date->format('d/m/Y') }}</td>
                <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $r->condition_after_return==='baik'?'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400':'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400' }}">{{ ucfirst(str_replace('_',' ',$r->condition_after_return)) }}</span></td>
                <td class="py-3 px-4 font-medium {{ $r->fine > 0 ? 'text-red-500' : '' }}">Rp {{ number_format($r->fine, 0, ',', '.') }}</td>
                <td class="py-3 px-4 text-gray-500">{{ Str::limit($r->note, 30) ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-12 text-gray-500"><i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>Belum ada pengembalian</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-white/5">{{ $returns->links() }}</div>
    </div>
</div>
@endsection
