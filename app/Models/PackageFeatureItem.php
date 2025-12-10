<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PackageFeatureItem extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'package_feature_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'package_feature_heading_id',
        'name',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Get the heading that owns the item.
     */
    public function heading(): BelongsTo
    {
        return $this->belongsTo(PackageFeatureHeading::class, 'package_feature_heading_id');
    }

    /**
     * Get the package through the heading.
     */
    public function package(): BelongsTo
    {
        return $this->heading->package();
    }
}
