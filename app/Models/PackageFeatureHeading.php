<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PackageFeatureHeading extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'package_feature_headings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_service_package_id',
        'title',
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
     * Get the package that owns the heading.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(CustomerServicePackage::class, 'customer_service_package_id');
    }

    /**
     * Get the feature items for the heading.
     */
    public function featureItems(): HasMany
    {
        return $this->hasMany(PackageFeatureItem::class, 'package_feature_heading_id')
                    ->orderBy('sort_order');
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Delete all related items when heading is deleted
        static::deleting(function ($heading) {
            $heading->featureItems()->delete();
        });
    }


}
