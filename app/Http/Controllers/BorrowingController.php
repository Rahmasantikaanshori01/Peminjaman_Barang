<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'details.item']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $items = Item::where('stock', '>', 0)->with('category')->get();
        $users = User::where('role', 'user')->get();
        return view('borrowings.create', compact('items', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
            'note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        // Validate stock
        foreach ($request->items as $itemData) {
            $item = Item::findOrFail($itemData['item_id']);
            if ($item->stock < $itemData['qty']) {
                return back()->withInput()->with('error', "Stok {$item->name} tidak mencukupi! Tersedia: {$item->stock}");
            }
        }

        DB::beginTransaction();
        try {
            $borrowing = Borrowing::create([
                'user_id' => $request->user_id,
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->return_date,
                'status' => 'dipinjam',
                'note' => $request->note,
            ]);

            foreach ($request->items as $itemData) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                ]);

                // Decrease stock
                Item::where('id', $itemData['item_id'])->decrement('stock', $itemData['qty']);
            }

            DB::commit();
            return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat peminjaman: ' . $e->getMessage());
        }
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'details.item.category', 'returnRecord']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status === 'dipinjam' || $borrowing->status === 'terlambat') {
            // Return stock
            foreach ($borrowing->details as $detail) {
                Item::where('id', $detail->item_id)->increment('stock', $detail->qty);
            }
        }
        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dihapus!');
    }
}
