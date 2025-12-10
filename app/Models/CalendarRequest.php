<?php

namespace App\Models;

use App\Models\BookCalendar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CalendarRequest extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function bookCalendar()
    {
        return $this->belongsTo(BookCalendar::class, 'book_id', 'id');
    }
}
