<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::sum('stock');
        $totalUsers = User::where('role', 'user')->count();
        $totalBorrowed = Borrowing::where('status', 'dipinjam')->count();
        $totalOverdue = Borrowing::where('status', 'dipinjam')
            ->where('return_date', '<', Carbon::today())
            ->count();

        // Update overdue status
        Borrowing::where('status', 'dipinjam')
            ->where('return_date', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $totalOverdue = Borrowing::where('status', 'terlambat')->count();

        // Chart data - last 6 months
        $chartLabels = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $chartLabels[] = $month->translatedFormat('M Y');
            $chartData[] = Borrowing::whereMonth('borrow_date', $month->month)
                ->whereYear('borrow_date', $month->year)
                ->count();
        }

        $recentBorrowings = Borrowing::with(['user', 'details.item'])
            ->latest()
            ->take(5)
            ->get();

        $topItems = BorrowingDetail::selectRaw('item_id, SUM(qty) as total_borrowed')
            ->groupBy('item_id')
            ->orderByDesc('total_borrowed')
            ->take(5)
            ->with('item')
            ->get();

        return view('dashboard.index', compact(
            'totalItems',
            'totalUsers',
            'totalBorrowed',
            'totalOverdue',
            'chartLabels',
            'chartData',
            'recentBorrowings',
            'topItems'
        ));
    }
}
