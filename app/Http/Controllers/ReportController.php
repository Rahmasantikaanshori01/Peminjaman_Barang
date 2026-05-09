<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'details.item', 'returnRecord']);

        if ($request->filled('start_date')) {
            $query->where('borrow_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('borrow_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalBorrowings = (clone $query)->count();
        $totalReturned = (clone $query)->where('status', 'dikembalikan')->count();
        $totalActive = (clone $query)->where('status', 'dipinjam')->count();
        $totalOverdue = (clone $query)->where('status', 'terlambat')->count();

        $borrowings = $query->latest()->paginate(15)->withQueryString();

        return view('reports.index', compact('borrowings', 'totalBorrowings', 'totalReturned', 'totalActive', 'totalOverdue'));
    }

    public function exportPdf(Request $request)
    {
        $query = Borrowing::with(['user', 'details.item', 'returnRecord']);

        if ($request->filled('start_date')) {
            $query->where('borrow_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('borrow_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->get();

        $pdf = Pdf::loadView('reports.pdf', compact('borrowings'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-' . Carbon::now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Borrowing::with(['user', 'details.item', 'returnRecord']);

        if ($request->filled('start_date')) {
            $query->where('borrow_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('borrow_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->get();

        $filename = 'laporan-peminjaman-' . Carbon::now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($borrowings) {
            $file = fopen('php://output', 'w');
            // BOM for UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'Peminjam', 'Barang', 'Jumlah', 'Tgl Pinjam', 'Tgl Kembali', 'Status', 'Denda', 'Catatan']);

            foreach ($borrowings as $i => $b) {
                $items = $b->details->map(fn($d) => $d->item->name)->implode(', ');
                $qty = $b->details->sum('qty');
                $fine = $b->returnRecord ? 'Rp ' . number_format($b->returnRecord->fine, 0, ',', '.') : '-';

                fputcsv($file, [
                    $i + 1,
                    $b->user->name,
                    $items,
                    $qty,
                    $b->borrow_date->format('d/m/Y'),
                    $b->return_date->format('d/m/Y'),
                    ucfirst($b->status),
                    $fine,
                    $b->note ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
