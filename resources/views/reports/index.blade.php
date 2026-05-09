@extends('layouts.app')
@section('title', 'Laporan')
@section('header', 'Laporan Peminjaman')
@section('content')
<div class="space-y-6 slide-up">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div><h2 class="text-xl font-bold">Laporan Peminjaman</h2><p class="text-sm text-gray-500">Filter dan export laporan</p></div>
        <div class="flex gap-2">
            <a href="{{ route('reports.pdf', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-red-500 text-white font-medium text-sm hover:bg-red-600 transition flex items-center gap-2"><i data-lucide="file-text" class="w-4 h-4"></i> Export PDF</a>
            <a href="{{ route('reports.excel', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-green-500 text-white font-medium text-sm hover:bg-green-600 transition flex items-center gap-2"><i data-lucide="table" class="w-4 h-4"></i> Export Excel</a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php $rs = [
            ['label'=>'Total','val'=>$totalBorrowings,'color'=>'from-blue-500 to-blue-600'],
            ['label'=>'Aktif','val'=>$totalActive,'color'=>'from-cyan-500 to-cyan-600'],
            ['label'=>'Dikembalikan','val'=>$totalReturned,'color'=>'from-green-500 to-green-600'],
            ['label'=>'Terlambat','val'=>$totalOverdue,'color'=>'from-red-500 to-red-600'],
        ]; @endphp
        @foreach($rs as $s)
        <div class="glass rounded-xl p-4 text-center"><p class="text-sm text-gray-500">{{ $s['label'] }}</p><p class="text-2xl font-bold mt-1">{{ $s['val'] }}</p></div>
        @endforeach
    </div>

    {{-- Filter --}}
    <div class="glass rounded-2xl p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div><label class="block text-xs text-gray-500 mb-1">Dari Tanggal</label><input type="date" name="start_date" value="{{ request('start_date') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm outline-none focus:ring-2 focus:ring-blue-500"></div>
            <div><label class="block text-xs text-gray-500 mb-1">Sampai Tanggal</label><input type="date" name="end_date" value="{{ request('end_date') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm outline-none focus:ring-2 focus:ring-blue-500"></div>
            <div><label class="block text-xs text-gray-500 mb-1">Status</label><select name="status" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 text-sm outline-none"><option value="">Semua</option><option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option><option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option><option value="terlambat" {{ request('status')=='terlambat'?'selected':'' }}>Terlambat</option></select></div>
            <div class="flex items-end"><button type="submit" class="px-4 py-2.5 rounded-xl bg-blue-500 text-white text-sm font-medium hover:bg-blue-600 transition flex items-center gap-2"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button></div>
        </form>
    </div>

    {{-- Table --}}
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm" id="reportTable">
            <thead><tr class="bg-gray-50/50 dark:bg-white/5"><th class="text-left py-3 px-4 font-medium text-gray-500">#</th><th class="text-left py-3 px-4 font-medium text-gray-500">Peminjam</th><th class="text-left py-3 px-4 font-medium text-gray-500">Barang</th><th class="text-left py-3 px-4 font-medium text-gray-500">Qty</th><th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Pinjam</th><th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Kembali</th><th class="text-left py-3 px-4 font-medium text-gray-500">Status</th><th class="text-left py-3 px-4 font-medium text-gray-500">Denda</th></tr></thead>
            <tbody>
            @forelse($borrowings as $b)
            <tr class="border-t border-gray-100 dark:border-white/5 hover:bg-gray-50/50 dark:hover:bg-white/5 transition">
                <td class="py-3 px-4">{{ $loop->iteration + ($borrowings->currentPage()-1) * $borrowings->perPage() }}</td>
                <td class="py-3 px-4 font-medium">{{ $b->user->name }}</td>
                <td class="py-3 px-4">{{ $b->details->pluck('item.name')->implode(', ') }}</td>
                <td class="py-3 px-4">{{ $b->details->sum('qty') }}</td>
                <td class="py-3 px-4">{{ $b->borrow_date->format('d/m/Y') }}</td>
                <td class="py-3 px-4">{{ $b->return_date->format('d/m/Y') }}</td>
                <td class="py-3 px-4">
                    @if($b->status==='dipinjam')<span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">Dipinjam</span>
                    @elseif($b->status==='dikembalikan')<span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">Dikembalikan</span>
                    @else<span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">Terlambat</span>@endif
                </td>
                <td class="py-3 px-4">{{ $b->returnRecord ? 'Rp '.number_format($b->returnRecord->fine,0,',','.') : '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-12 text-gray-500">Tidak ada data</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-white/5">{{ $borrowings->links() }}</div>
    </div>
</div>
@endsection
