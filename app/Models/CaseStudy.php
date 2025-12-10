<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Milestone;
use App\Models\Achievement;
use App\Models\ProjectBook;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaseStudy extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function testimonial()
    {
        return $this->belongsTo(Testimonial::class, 'testimonial_id');
    }

    /** 🏆 Achievements Relation */
    public function achievements()
    {
        return $this->hasMany(Achievement::class, 'case_study_id');
    }

    /** 🧩 Milestones Relation */
    public function milestones()
    {
        return $this->hasMany(Milestone::class, 'case_study_id');
    }

    public function projectBooks()
    {
        return $this->morphMany(ProjectBook::class, 'item');
    }
}
