@extends('layouts.app')
@section('title', 'Buat Peminjaman')
@section('header', 'Buat Peminjaman')
@section('content')
<div class="max-w-3xl mx-auto slide-up" x-data="borrowingForm()">
    <div class="glass rounded-2xl p-6">
        <h3 class="text-lg font-semibold mb-6 flex items-center gap-2"><i data-lucide="hand-helping" class="w-5 h-5 text-blue-500"></i> Form Peminjaman Baru</h3>
        <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Peminjam</label>
                    <select name="user_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <option value="">Pilih Peminjam</option>
                        @foreach($users as $u)<option value="{{ $u->id }}" {{ old('user_id')==$u->id?'selected':'' }}>{{ $u->name }} ({{ $u->email }})</option>@endforeach
                    </select>
                    @error('user_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div></div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Kembali</label>
                    <input type="date" name="return_date" value="{{ old('return_date') }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
            </div>

            {{-- Items --}}
            <div>
                <div class="flex justify-between items-center mb-3">
                    <label class="text-sm font-medium">Barang yang Dipinjam</label>
                    <button type="button" @click="addItem()" class="px-3 py-1.5 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-medium hover:bg-blue-100 dark:hover:bg-blue-500/20 transition flex items-center gap-1"><i data-lucide="plus" class="w-3 h-3"></i> Tambah Barang</button>
                </div>
                <template x-for="(row, index) in items" :key="index">
                    <div class="flex gap-3 mb-3 items-end">
                        <div class="flex-1">
                            <select :name="'items['+index+'][item_id]'" x-model="row.item_id" @change="updateStock(index)" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                                <option value="">Pilih Barang</option>
                                @foreach($items as $item)<option value="{{ $item->id }}" data-stock="{{ $item->stock }}">{{ $item->name }} ({{ $item->code }}) - Stok: {{ $item->stock }}</option>@endforeach
                            </select>
                        </div>
                        <div class="w-28">
                            <input type="number" :name="'items['+index+'][qty]'" x-model.number="row.qty" min="1" :max="row.maxStock" required placeholder="Qty" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        </div>
                        <div class="w-20 text-center">
                            <span class="text-xs text-gray-500" x-text="'Stok: ' + row.maxStock"></span>
                        </div>
                        <button type="button" @click="removeItem(index)" x-show="items.length > 1" class="p-2.5 rounded-xl bg-red-50 dark:bg-red-500/10 text-red-500 hover:bg-red-100 dark:hover:bg-red-500/20 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                </template>
                @error('items')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <textarea name="note" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 focus:ring-2 focus:ring-blue-500 outline-none text-sm">{{ old('note') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-ripple px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium text-sm shadow-lg shadow-blue-500/25">Simpan Peminjaman</button>
                <a href="{{ route('borrowings.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function borrowingForm() {
    return {
        items: [{ item_id: '', qty: 1, maxStock: 0 }],
        addItem() { this.items.push({ item_id: '', qty: 1, maxStock: 0 }); this.$nextTick(() => lucide.createIcons()); },
        removeItem(i) { this.items.splice(i, 1); },
        updateStock(i) {
            const sel = document.querySelectorAll('select[name^="items"]')[i];
            const opt = sel?.selectedOptions[0];
            this.items[i].maxStock = parseInt(opt?.dataset?.stock || 0);
            this.items[i].qty = 1;
        }
    }
}
</script>
@endpush
