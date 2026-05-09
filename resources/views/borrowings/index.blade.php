@extends('layouts.app')
@section('title', 'Peminjaman')
@section('header', 'Manajemen Peminjaman')
@section('content')
<div class="space-y-6 slide-up">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div><h2 class="text-xl font-bold">Daftar Peminjaman</h2><p class="text-sm text-gray-500">Kelola peminjaman barang</p></div>
        <a href="{{ route('borrowings.create') }}" class="btn-ripple px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm shadow-lg shadow-blue-500/25 flex items-center gap-2"><i data-lucide="plus" class="w-4 h-4"></i> Buat Peminjaman</a>
    </div>
    <div class="glass rounded-2xl p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1"><i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            <select name="status" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm outline-none"><option value="">Semua Status</option><option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option><option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option><option value="terlambat" {{ request('status')=='terlambat'?'selected':'' }}>Terlambat</option></select>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-white/10 text-sm font-medium transition flex items-center gap-2"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
        </form>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50/50 dark:bg-white/5"><th class="text-left py-3 px-4 font-medium text-gray-500">#</th><th class="text-left py-3 px-4 font-medium text-gray-500">Peminjam</th><th class="text-left py-3 px-4 font-medium text-gray-500">Barang</th><th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Pinjam</th><th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Kembali</th><th class="text-left py-3 px-4 font-medium text-gray-500">Status</th><th class="text-left py-3 px-4 font-medium text-gray-500">Aksi</th></tr></thead>
            <tbody>
            @forelse($borrowings as $b)
            <tr class="border-t border-gray-100 dark:border-white/5 hover:bg-gray-50/50 dark:hover:bg-white/5 transition">
                <td class="py-3 px-4">{{ $loop->iteration + ($borrowings->currentPage()-1) * $borrowings->perPage() }}</td>
                <td class="py-3 px-4 font-medium">{{ $b->user->name }}</td>
                <td class="py-3 px-4"><div class="space-y-1">@foreach($b->details as $d)<span class="inline-block px-2 py-0.5 rounded-lg bg-gray-100 dark:bg-white/10 text-xs mr-1 mb-1">{{ $d->item->name }} ({{ $d->qty }})</span>@endforeach</div></td>
                <td class="py-3 px-4">{{ $b->borrow_date->format('d/m/Y') }}</td>
                <td class="py-3 px-4">{{ $b->return_date->format('d/m/Y') }}</td>
                <td class="py-3 px-4">
                    @if($b->status==='dipinjam')<span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">Dipinjam</span>
                    @elseif($b->status==='dikembalikan')<span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">Dikembalikan</span>
                    @else<span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">Terlambat</span>@endif
                </td>
                <td class="py-3 px-4">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('borrowings.show', $b) }}" class="p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-500/10 text-blue-500 transition"><i data-lucide="eye" class="w-4 h-4"></i></a>
                        @if($b->status !== 'dikembalikan')
                        <a href="{{ route('returns.create', ['borrowing_id' => $b->id]) }}" class="p-2 rounded-lg hover:bg-green-50 dark:hover:bg-green-500/10 text-green-500 transition" title="Kembalikan"><i data-lucide="undo-2" class="w-4 h-4"></i></a>
                        @endif
                        <form method="POST" action="{{ route('borrowings.destroy', $b) }}" class="inline" onsubmit="event.preventDefault();Swal.fire({title:'Hapus peminjaman?',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',confirmButtonText:'Hapus',cancelButtonText:'Batal',background:document.documentElement.classList.contains('dark')?'#1e293b':'#fff',color:document.documentElement.classList.contains('dark')?'#e2e8f0':'#1e293b'}).then(r=>{if(r.isConfirmed)this.submit()})">@csrf @method('DELETE')<button type="submit" class="p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/10 text-red-500 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-12 text-gray-500"><i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>Belum ada peminjaman</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-white/5">{{ $borrowings->links() }}</div>
    </div>
</div>
@endsection
