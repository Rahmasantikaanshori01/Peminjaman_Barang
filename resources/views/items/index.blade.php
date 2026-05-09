@extends('layouts.app')
@section('title', 'Barang')
@section('header', 'Manajemen Barang')
@section('content')
<div class="space-y-6 slide-up">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold">Daftar Barang</h2>
            <p class="text-sm text-gray-500">Kelola semua barang inventaris</p>
        </div>
        <a href="{{ route('items.create') }}" class="btn-ripple px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm hover:from-blue-600 hover:to-purple-700 transition-all shadow-lg shadow-blue-500/25 flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Barang
        </a>
    </div>
    {{-- Filters --}}
    <div class="glass rounded-2xl p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm transition">
            </div>
            <select name="category_id" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 text-sm font-medium transition flex items-center gap-2"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
        </form>
    </div>
    {{-- Table --}}
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="bg-gray-50/50 dark:bg-white/5">
                    <th class="text-left py-3 px-4 font-medium text-gray-500">#</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Gambar</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Nama</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Kode</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Kategori</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Stok</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Kondisi</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Aksi</th>
                </tr></thead>
                <tbody>
                @forelse($items as $item)
                <tr class="border-t border-gray-100 dark:border-white/5 hover:bg-gray-50/50 dark:hover:bg-white/5 transition">
                    <td class="py-3 px-4">{{ $loop->iteration + ($items->currentPage()-1) * $items->perPage() }}</td>
                    <td class="py-3 px-4">
                        @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" class="w-12 h-12 object-cover rounded-lg">
                        @else
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-500/20 dark:to-purple-500/20 flex items-center justify-center"><i data-lucide="image" class="w-5 h-5 text-gray-400"></i></div>
                        @endif
                    </td>
                    <td class="py-3 px-4 font-medium">{{ $item->name }}</td>
                    <td class="py-3 px-4"><span class="px-2 py-1 rounded-lg bg-gray-100 dark:bg-white/10 text-xs font-mono">{{ $item->code }}</span></td>
                    <td class="py-3 px-4">{{ $item->category->name }}</td>
                    <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $item->stock > 5 ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : ($item->stock > 0 ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400' : 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400') }}">{{ $item->stock }}</span></td>
                    <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $item->condition_status === 'baik' ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400' }}">{{ ucfirst(str_replace('_',' ',$item->condition_status)) }}</span></td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('items.show', $item) }}" class="p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-500/10 text-blue-500 transition"><i data-lucide="eye" class="w-4 h-4"></i></a>
                            <a href="{{ route('items.edit', $item) }}" class="p-2 rounded-lg hover:bg-yellow-50 dark:hover:bg-yellow-500/10 text-yellow-500 transition"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                            <form method="POST" action="{{ route('items.destroy', $item) }}" class="inline" onsubmit="event.preventDefault();Swal.fire({title:'Hapus barang?',text:'Data akan dihapus permanen!',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',confirmButtonText:'Hapus',cancelButtonText:'Batal',background:document.documentElement.classList.contains('dark')?'#1e293b':'#fff',color:document.documentElement.classList.contains('dark')?'#e2e8f0':'#1e293b'}).then(r=>{if(r.isConfirmed)this.submit()})">@csrf @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/10 text-red-500 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-12 text-gray-500"><i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i><p>Tidak ada data barang</p></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-white/5">{{ $items->links() }}</div>
    </div>
</div>
@endsection
