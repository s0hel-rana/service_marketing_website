<?php

namespace App\Models;

use App\Models\ProjectBook;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function projectBooks()
    {
        return $this->morphMany(ProjectBook::class, 'item');
    }
}
