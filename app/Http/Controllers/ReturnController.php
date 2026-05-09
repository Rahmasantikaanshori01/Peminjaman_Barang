<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\ReturnRecord;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnRecord::with(['borrowing.user', 'borrowing.details.item']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('borrowing.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $returns = $query->latest()->paginate(10)->withQueryString();
        return view('returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $borrowing = null;
        if ($request->filled('borrowing_id')) {
            $borrowing = Borrowing::with(['user', 'details.item'])
                ->whereIn('status', ['dipinjam', 'terlambat'])
                ->findOrFail($request->borrowing_id);
        }

        $borrowings = Borrowing::with('user')
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->doesntHave('returnRecord')
            ->get();

        return view('returns.create', compact('borrowings', 'borrowing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'return_date' => 'required|date',
            'condition_after_return' => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'fine' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        $borrowing = Borrowing::with('details')->findOrFail($request->borrowing_id);

        if ($borrowing->status === 'dikembalikan') {
            return back()->with('error', 'Peminjaman ini sudah dikembalikan!');
        }

        // Calculate fine if overdue
        $fine = $request->fine ?? 0;
        if (Carbon::parse($request->return_date)->greaterThan($borrowing->return_date)) {
            $daysLate = Carbon::parse($request->return_date)->diffInDays($borrowing->return_date);
            $fine = $fine > 0 ? $fine : $daysLate * 5000; // Rp 5.000 per day
        }

        DB::beginTransaction();
        try {
            ReturnRecord::create([
                'borrowing_id' => $request->borrowing_id,
                'return_date' => $request->return_date,
                'fine' => $fine,
                'condition_after_return' => $request->condition_after_return,
                'note' => $request->note,
            ]);

            // Update borrowing status
            $borrowing->update(['status' => 'dikembalikan']);

            // Restore stock
            foreach ($borrowing->details as $detail) {
                Item::where('id', $detail->item_id)->increment('stock', $detail->qty);
            }

            DB::commit();
            return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil diproses!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
}
