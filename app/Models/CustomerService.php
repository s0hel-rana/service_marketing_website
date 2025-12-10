<?php

namespace App\Models;

use App\Models\ProjectBook;
use App\Models\CustomerServiceType;
use App\Models\CustomerServicePackage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CustomerService extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'string',
        'sort_order' => 'integer',
        'views' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-increment views when retrieving
        static::retrieved(function ($model) {
            // You can implement view counter logic here if needed
        });
    }

    /**
     * Relationships
     */

    /**
     * Get the customer service type that owns the customer service.
     */
    public function customerServiceType()
    {
        return $this->belongsTo(CustomerServiceType::class, 'customer_service_type_id');
    }

    /**
     * Scopes
     */

    /**
     * Scope a query to only include active customer services.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include inactive customer services.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope a query to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }

    /**
     * Scope a query to filter by service type.
     */
    public function scopeByType($query, $typeId)
    {
        return $query->where('customer_service_type_id', $typeId);
    }

    /**
     * Accessors & Mutators
     */

    /**
     * Get the customer service's status label.
     */
    public function getStatusLabelAttribute()
    {
        return $this->status == 'active'
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';
    }

    /**
     * Get the customer service's short title or title if short title is null.
     */
    public function getDisplayTitleAttribute()
    {
        return $this->short_title ?? $this->title;
    }

    /**
     * Get the customer service's excerpt from main description.
     */
    public function getExcerptAttribute()
    {
        if (!$this->main_description) {
            return '';
        }

        $text = strip_tags($this->main_description);
        return \Illuminate\Support\Str::limit($text, 150);
    }

    /**
     * Check if customer service has featured image.
     */
    public function hasFeaturedImage()
    {
        return !empty($this->featured_image_base64);
    }

    /**
     * Check if customer service has banner image.
     */
    public function hasBannerImage()
    {
        return !empty($this->banner_image_base64);
    }

    /**
     * Check if customer service has last image.
     */
    public function hasLastImage()
    {
        return !empty($this->last_image_base64);
    }

    /**
     * Check if customer service is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Increment views count.
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get packages relationship
     */
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(
            CustomerServicePackage::class,
            'customer_service_packages_pivot',
            'customer_service_id',
            'customer_service_package_id'
        )->withPivot(['start_date', 'end_date', 'custom_price', 'status', 'notes'])
            ->withTimestamps();
    }

    /**
     * Get active packages only
     */
    public function activePackages(): BelongsToMany
    {
        return $this->packages()->wherePivot('status', 'active');
    }

    /**
     * Get inactive packages only
     */
    public function inactivePackages(): BelongsToMany
    {
        return $this->packages()->wherePivot('status', 'inactive');
    }

    /**
     * Get expired packages only
     */
    public function expiredPackages(): BelongsToMany
    {
        return $this->packages()->wherePivot('status', 'expired');
    }

    /**
     * Check if service has specific package
     */
    public function hasPackage($packageId): bool
    {
        return $this->packages()->where('customer_service_package_id', $packageId)->exists();
    }

    /**
     * Check if service has active package
     */
    public function hasActivePackage($packageId): bool
    {
        return $this->activePackages()->where('customer_service_package_id', $packageId)->exists();
    }

    /**
     * Attach package to service
     */
    public function attachPackage($packageId, array $attributes = [])
    {
        if ($this->hasPackage($packageId)) {
            return false;
        }

        return $this->packages()->attach($packageId, array_merge([
            'status' => 'active',
            'start_date' => now(),
        ], $attributes));
    }

    /**
     * Detach package from service
     */
    public function detachPackage($packageId)
    {
        return $this->packages()->detach($packageId);
    }

    /**
     * Update package pivot data
     */
    public function updatePackage($packageId, array $attributes)
    {
        return $this->packages()->updateExistingPivot($packageId, $attributes);
    }

    /**
     * Sync packages for service
     */
    public function syncPackages(array $packages)
    {
        return $this->packages()->sync($packages);
    }

    /**
     * Activate package
     */
    public function activatePackage($packageId)
    {
        return $this->updatePackage($packageId, ['status' => 'active']);
    }

    /**
     * Deactivate package
     */
    public function deactivatePackage($packageId)
    {
        return $this->updatePackage($packageId, ['status' => 'inactive']);
    }

    /**
     * Expire package
     */
    public function expirePackage($packageId)
    {
        return $this->updatePackage($packageId, [
            'status' => 'expired',
            'end_date' => now()
        ]);
    }

    /**
     * Get current active package
     */
    public function getCurrentPackage()
    {
        return $this->activePackages()
            ->wherePivot('start_date', '<=', now())
            ->where(function ($query) {
                $query->whereNull('customer_service_packages_pivot.end_date')
                    ->orWherePivot('end_date', '>=', now());
            })
            ->first();
    }

    public function projectBooks()
    {
        return $this->morphMany(ProjectBook::class, 'item');
    }
}
