@extends('layouts.app')
@section('title', 'Proses Pengembalian')
@section('header', 'Proses Pengembalian')
@section('content')
<div class="max-w-2xl mx-auto slide-up">
    <div class="glass rounded-2xl p-6">
        <h3 class="text-lg font-semibold mb-6 flex items-center gap-2"><i data-lucide="undo-2" class="w-5 h-5 text-green-500"></i> Form Pengembalian</h3>
        <form method="POST" action="{{ route('returns.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Pilih Peminjaman</label>
                <select name="borrowing_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                    <option value="">Pilih peminjaman</option>
                    @foreach($borrowings as $b)
                    <option value="{{ $b->id }}" {{ ($borrowing && $borrowing->id == $b->id) || old('borrowing_id') == $b->id ? 'selected' : '' }}>
                        #{{ $b->id }} - {{ $b->user->name }} ({{ $b->borrow_date->format('d/m/Y') }})
                    </option>
                    @endforeach
                </select>
                @error('borrowing_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            @if($borrowing)
            <div class="p-4 rounded-xl bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-sm">
                <p class="font-medium text-blue-700 dark:text-blue-400 mb-2">Detail Peminjaman:</p>
                <div class="space-y-1">
                    <p>Peminjam: <strong>{{ $borrowing->user->name }}</strong></p>
                    <p>Tgl Pinjam: {{ $borrowing->borrow_date->format('d/m/Y') }} → Tgl Kembali: {{ $borrowing->return_date->format('d/m/Y') }}</p>
                    <p>Barang: @foreach($borrowing->details as $d)<span class="inline-block px-2 py-0.5 rounded bg-white/50 dark:bg-white/10 text-xs mr-1">{{ $d->item->name }} ({{ $d->qty }})</span>@endforeach</p>
                </div>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Pengembalian</label>
                <input type="date" name="return_date" value="{{ old('return_date', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kondisi Barang Setelah Kembali</label>
                <select name="condition_after_return" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                    <option value="hilang">Hilang</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Denda (Rp) <span class="text-gray-400 text-xs">- otomatis jika terlambat</span></label>
                <input type="number" name="fine" value="{{ old('fine', 0) }}" min="0" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <textarea name="note" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">{{ old('note') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-ripple px-6 py-2.5 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 text-white font-medium text-sm shadow-lg shadow-green-500/25">Proses Pengembalian</button>
                <a href="{{ route('returns.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
