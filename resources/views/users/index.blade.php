@extends('layouts.app')
@section('title', 'Users')
@section('header', 'Manajemen Users')
@section('content')
<div class="space-y-6 slide-up">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div><h2 class="text-xl font-bold">Daftar Users</h2><p class="text-sm text-gray-500">Kelola pengguna sistem</p></div>
        <a href="{{ route('users.create') }}" class="btn-ripple px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm hover:from-blue-600 hover:to-purple-700 transition-all shadow-lg shadow-blue-500/25 flex items-center gap-2"><i data-lucide="user-plus" class="w-4 h-4"></i> Tambah User</a>
    </div>
    <div class="glass rounded-2xl p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1"><i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            <select name="role" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm outline-none"><option value="">Semua Role</option><option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option><option value="petugas" {{ request('role')=='petugas'?'selected':'' }}>Petugas</option><option value="user" {{ request('role')=='user'?'selected':'' }}>User</option></select>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 text-sm font-medium transition flex items-center gap-2"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
        </form>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50/50 dark:bg-white/5"><th class="text-left py-3 px-4 font-medium text-gray-500">#</th><th class="text-left py-3 px-4 font-medium text-gray-500">Nama</th><th class="text-left py-3 px-4 font-medium text-gray-500">Email</th><th class="text-left py-3 px-4 font-medium text-gray-500">Phone</th><th class="text-left py-3 px-4 font-medium text-gray-500">Role</th><th class="text-left py-3 px-4 font-medium text-gray-500">Aksi</th></tr></thead>
            <tbody>
            @forelse($users as $u)
            <tr class="border-t border-gray-100 dark:border-white/5 hover:bg-gray-50/50 dark:hover:bg-white/5 transition">
                <td class="py-3 px-4">{{ $loop->iteration + ($users->currentPage()-1) * $users->perPage() }}</td>
                <td class="py-3 px-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($u->name,0,1)) }}</div><span class="font-medium">{{ $u->name }}</span></div></td>
                <td class="py-3 px-4">{{ $u->email }}</td>
                <td class="py-3 px-4">{{ $u->phone ?? '-' }}</td>
                <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $u->role==='admin'?'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400':($u->role==='petugas'?'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400':'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400') }}">{{ ucfirst($u->role) }}</span></td>
                <td class="py-3 px-4">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('users.edit', $u) }}" class="p-2 rounded-lg hover:bg-yellow-50 dark:hover:bg-yellow-500/10 text-yellow-500 transition"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline" onsubmit="event.preventDefault();Swal.fire({title:'Hapus user?',text:'Data user akan dihapus!',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',confirmButtonText:'Hapus',cancelButtonText:'Batal',background:document.documentElement.classList.contains('dark')?'#1e293b':'#fff',color:document.documentElement.classList.contains('dark')?'#e2e8f0':'#1e293b'}).then(r=>{if(r.isConfirmed)this.submit()})">@csrf @method('DELETE')<button type="submit" class="p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/10 text-red-500 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button></form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-12 text-gray-500">Tidak ada user</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-gray-100 dark:border-white/5">{{ $users->links() }}</div>
    </div>
</div>
@endsection
