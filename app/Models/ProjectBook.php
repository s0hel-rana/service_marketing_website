<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectBook extends Model
{
    use HasFactory;

    protected $guarded = [];

     public function item()
    {
        return $this->morphTo();
    }
}
