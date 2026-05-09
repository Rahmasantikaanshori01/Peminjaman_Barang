<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'borrowing_id',
        'return_date',
        'fine',
        'condition_after_return',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'fine' => 'decimal:2',
        ];
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}
