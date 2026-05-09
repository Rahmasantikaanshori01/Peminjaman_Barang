@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('content')
<div class="space-y-6">
    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php $stats = [
            ['label'=>'Total Barang','value'=>$totalItems,'icon'=>'box','color'=>'from-blue-500 to-blue-600','shadow'=>'shadow-blue-500/20'],
            ['label'=>'Total User','value'=>$totalUsers,'icon'=>'users','color'=>'from-purple-500 to-purple-600','shadow'=>'shadow-purple-500/20'],
            ['label'=>'Dipinjam','value'=>$totalBorrowed,'icon'=>'hand-helping','color'=>'from-cyan-500 to-cyan-600','shadow'=>'shadow-cyan-500/20'],
            ['label'=>'Terlambat','value'=>$totalOverdue,'icon'=>'alert-triangle','color'=>'from-red-500 to-red-600','shadow'=>'shadow-red-500/20'],
        ]; @endphp
        @foreach($stats as $i => $s)
        <div class="glass rounded-2xl p-5 card-glow transition-all duration-300 hover:scale-[1.02] slide-up" style="animation-delay: {{ $i * 100 }}ms">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $s['label'] }}</p>
                    <p class="text-3xl font-bold mt-1" x-data="{ count: 0, target: {{ $s['value'] }} }" x-init="let interval = setInterval(() => { if(count < target) { count += Math.max(1, Math.ceil(target/30)); if(count > target) count = target; } else clearInterval(interval); }, 40)" x-text="count">0</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $s['color'] }} flex items-center justify-center shadow-lg {{ $s['shadow'] }}">
                    <i data-lucide="{{ $s['icon'] }}" class="w-6 h-6 text-white"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chart --}}
        <div class="lg:col-span-2 glass rounded-2xl p-6 slide-up" style="animation-delay:400ms">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2"><i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-500"></i> Grafik Peminjaman</h3>
            <canvas id="borrowingChart" height="120"></canvas>
        </div>
        {{-- Top Items --}}
        <div class="glass rounded-2xl p-6 slide-up" style="animation-delay:500ms">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2"><i data-lucide="trending-up" class="w-5 h-5 text-purple-500"></i> Barang Populer</h3>
            <div class="space-y-3">
                @forelse($topItems as $ti)
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-white/5 hover:bg-gray-100 dark:hover:bg-white/10 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">{{ $loop->iteration }}</div>
                        <span class="text-sm font-medium">{{ $ti->item->name ?? '-' }}</span>
                    </div>
                    <span class="text-sm text-gray-500">{{ $ti->total_borrowed }}x</span>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Borrowings --}}
    <div class="glass rounded-2xl p-6 slide-up" style="animation-delay:600ms">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2"><i data-lucide="clock" class="w-5 h-5 text-cyan-500"></i> Peminjaman Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-200 dark:border-white/10">
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Peminjam</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Barang</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Pinjam</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Tgl Kembali</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-500">Status</th>
                </tr></thead>
                <tbody>
                @forelse($recentBorrowings as $b)
                <tr class="border-b border-gray-100 dark:border-white/5 hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <td class="py-3 px-4 font-medium">{{ $b->user->name }}</td>
                    <td class="py-3 px-4">{{ $b->details->pluck('item.name')->implode(', ') }}</td>
                    <td class="py-3 px-4">{{ $b->borrow_date->format('d/m/Y') }}</td>
                    <td class="py-3 px-4">{{ $b->return_date->format('d/m/Y') }}</td>
                    <td class="py-3 px-4">
                        @if($b->status === 'dipinjam')<span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">Dipinjam</span>
                        @elseif($b->status === 'dikembalikan')<span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">Dikembalikan</span>
                        @else<span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">Terlambat</span>@endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-8 text-gray-500">Belum ada peminjaman</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const isDark = document.documentElement.classList.contains('dark');
new Chart(document.getElementById('borrowingChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Peminjaman',
            data: @json($chartData),
            backgroundColor: 'rgba(96,165,250,0.5)',
            borderColor: 'rgba(96,165,250,1)',
            borderWidth: 2, borderRadius: 8, borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1, color: isDark ? '#94a3b8' : '#64748b' }, grid: { color: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)' } },
            x: { ticks: { color: isDark ? '#94a3b8' : '#64748b' }, grid: { display: false } }
        }
    }
});
</script>
@endpush
