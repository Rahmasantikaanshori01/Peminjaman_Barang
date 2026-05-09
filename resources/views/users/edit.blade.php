@extends('layouts.app')
@section('title', 'Edit User')
@section('header', 'Edit User')
@section('content')
<div class="max-w-xl mx-auto slide-up">
    <div class="glass rounded-2xl p-6">
        <h3 class="text-lg font-semibold mb-6 flex items-center gap-2"><i data-lucide="pencil" class="w-5 h-5 text-yellow-500"></i> Edit: {{ $user->name }}</h3>
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="block text-sm font-medium mb-1">Nama</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">@error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">@error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-medium mb-1">Password <span class="text-gray-400 text-xs">(kosongkan jika tidak diubah)</span></label><input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            <div><label class="block text-sm font-medium mb-1">Role</label><select name="role" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"><option value="user" {{ old('role',$user->role)=='user'?'selected':'' }}>User</option><option value="petugas" {{ old('role',$user->role)=='petugas'?'selected':'' }}>Petugas</option><option value="admin" {{ old('role',$user->role)=='admin'?'selected':'' }}>Admin</option></select></div>
            <div><label class="block text-sm font-medium mb-1">Phone</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm"></div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-ripple px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm shadow-lg shadow-blue-500/25">Update</button>
                <a href="{{ route('users.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
