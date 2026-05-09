<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id',
        'borrow_date',
        'return_date',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'return_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function returnRecord()
    {
        return $this->hasOne(ReturnRecord::class, 'borrowing_id');
    }

    public function isOverdue()
    {
        return $this->status === 'dipinjam' && now()->greaterThan($this->return_date);
    }
}
