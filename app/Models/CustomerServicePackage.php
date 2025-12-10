<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomerServicePackage extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customer_service_packages';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_service_type_id',
        'name',
        'slug',
        'package_tier',
        'status',
        'is_popular',
        'is_featured',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_popular' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the service type that owns the package.
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(CustomerServiceType::class, 'customer_service_type_id');
    }

    /**
     * Get the feature headings for the package.
     */
    public function featureHeadings(): HasMany
    {
        return $this->hasMany(PackageFeatureHeading::class, 'customer_service_package_id')
            ->orderBy('sort_order');
    }

    /**
     * Scope a query to only include active packages.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include popular packages.
     */
    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    /**
     * Scope a query to only include featured packages.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to filter by tier.
     */
    public function scopeTier($query, $tier)
    {
        return $query->where('package_tier', $tier);
    }

    /**
     * Get the tier display name.
     */
    public function getTierDisplayNameAttribute(): string
    {
        return ucfirst($this->package_tier);
    }

    /**
     * Get the tier badge color.
     */
    public function getTierBadgeColorAttribute(): string
    {
        return match ($this->package_tier) {
            'seed' => 'info',
            'growth' => 'primary',
            'premium' => 'success',
            default => 'secondary',
        };
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Delete all related headings when package is deleted
        static::deleting(function ($package) {
            $package->featureHeadings()->delete();
        });
    }

    public function customerServiceType()
    {
        return $this->belongsTo(\App\Models\CustomerServiceType::class);
    }
}
