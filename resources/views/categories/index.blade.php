@extends('layouts.app')
@section('title', 'Kategori')
@section('header', 'Manajemen Kategori')
@section('content')
<div class="space-y-6 slide-up">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div><h2 class="text-xl font-bold">Daftar Kategori</h2><p class="text-sm text-gray-500">Kelola kategori barang</p></div>
        <a href="{{ route('categories.create') }}" class="btn-ripple px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm hover:from-blue-600 hover:to-purple-700 transition-all shadow-lg shadow-blue-500/25 flex items-center gap-2"><i data-lucide="plus" class="w-4 h-4"></i> Tambah Kategori</a>
    </div>
    <div class="glass rounded-2xl p-4">
        <form method="GET" class="flex gap-3">
            <div class="relative flex-1"><i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 text-sm font-medium transition"><i data-lucide="search" class="w-4 h-4"></i></button>
        </form>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50/50 dark:bg-white/5"><th class="text-left py-3 px-4 font-medium text-gray-500">#</th><th class="text-left py-3 px-4 font-medium text-gray-500">Nama</th><th class="text-left py-3 px-4 font-medium text-gray-500">Deskripsi</th><th class="text-left py-3 px-4 font-medium text-gray-500">Jml Barang</th><th class="text-left py-3 px-4 font-medium text-gray-500">Aksi</th></tr></thead>
            <tbody>
            @forelse($categories as $cat)
            <tr class="border-t border-gray-100 dark:border-white/5 hover:bg-gray-50/50 dark:hover:bg-white/5 transition">
                <td class="py-3 px-4">{{ $loop->iteration + ($categories->currentPage()-1) * $categories->perPage() }}</td>
                <td class="py-3 px-4 font-medium">{{ $cat->name }}</td>
                <td class="py-3 px-4 text-gray-500">{{ Str::limit($cat->description, 50) ?? '-' }}</td>
                <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">{{ $cat->items_count }}</span></td>
                <td class="py-3 px-4">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('categories.edit', $cat) }}" class="p-2 rounded-lg hover:bg-yellow-50 dark:hover:bg-yellow-500/10 text-yellow-500 transition"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                        <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="inline" onsubmit="event.preventDefault();Swal.fire({title:'Hapus kategori?',text:'Semua barang di kategori ini akan ikut terhapus!',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',confirmButtonText:'Hapus',cancelButtonText:'Batal',background:document.documentElement.classList.contains('dark')?'#1e293b':'#fff',color:document.documentElement.classList.contains('dark')?'#e2e8f0':'#1e293b'}).then(r=>{if(r.isConfirmed)this.submit()})">@csrf @method('DELETE')<button type="submit" class="p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/10 text-red-500 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-12 text-gray-500"><i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i><p>Tidak ada kategori</p></td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-gray-100 dark:border-white/5">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
