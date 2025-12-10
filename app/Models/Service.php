<?php

namespace App\Models;

use App\Models\Overview;
use App\Models\ProjectBook;
use App\Models\ServiceCategory;
use App\Models\PartnerOutcomeSlider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id', 'id');
    }

    public function overviews()
    {
        return $this->hasMany(Overview::class, 'service_id', 'id');
    }
    public function outcome()
    {
        return $this->belongsTo(PartnerOutcomeSlider::class);
    }

    public function projectBooks()
    {
        return $this->morphMany(ProjectBook::class, 'item');
    }
}
