<?php

namespace App\Exports;

use App\Models\Borrowing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BorrowingExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Borrowing::with(['user', 'details.item', 'returnRecord']);

        if ($this->startDate) {
            $query->where('borrow_date', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->where('borrow_date', '<=', $this->endDate);
        }
        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Peminjam',
            'Barang',
            'Jumlah',
            'Tgl Pinjam',
            'Tgl Kembali',
            'Status',
            'Denda',
            'Catatan',
        ];
    }

    public function map($borrowing): array
    {
        $items = $borrowing->details->map(fn($d) => $d->item->name)->implode(', ');
        $qty = $borrowing->details->sum('qty');

        return [
            $borrowing->id,
            $borrowing->user->name,
            $items,
            $qty,
            $borrowing->borrow_date->format('d/m/Y'),
            $borrowing->return_date->format('d/m/Y'),
            ucfirst($borrowing->status),
            $borrowing->returnRecord ? 'Rp ' . number_format($borrowing->returnRecord->fine, 0, ',', '.') : '-',
            $borrowing->note ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
