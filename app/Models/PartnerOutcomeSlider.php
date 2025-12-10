<?php

namespace App\Models;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PartnerOutcomeSlider extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function testimonial()
    {
        return $this->belongsTo(Testimonial::class);
    }
}
