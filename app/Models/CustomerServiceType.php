<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerServiceType extends Model
{
    use HasFactory;
    /**
     * The table associated with the model.
     */
    protected $table = 'customer_service_types';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should have default values.
     */
    protected $attributes = [
        'status' => true,
    ];


    public function service()
    {
        return $this->hasOne(CustomerService::class, 'customer_service_type_id');
    }

    /**
     * Get the packages for this service type.
     */
    public function packages()
    {
        return $this->hasMany(CustomerServicePackage::class, 'customer_service_type_id');
    }

    /**
     * Get only active packages.
     */
    public function activePackages()
    {
        return $this->packages()->where('status', 'active');
    }

    /**
     * Scope a query to only include active service types.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Get packages grouped by tier.
     */
    public function getPackagesByTier()
    {
        return $this->packages()
            ->where('status', 'active')
            ->get()
            ->groupBy('package_tier');
    }
}
