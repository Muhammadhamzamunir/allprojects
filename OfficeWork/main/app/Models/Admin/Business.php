<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property $name
 * @property $email
 * @property $phone
 * @property $address
 * @property $country
 * @property $state
 * @property $city
 * @property $postcode
 */
class Business extends Model
{
    use HasFactory, HasUuids;

    protected $connection = 'mysql';

    /**
     * @var string[]
     */
    protected $fillable = ['name', 'email', 'phone', 'address', 'country', 'state', 'city', 'postcode', 'registration_number', 'logo'];

    public $timestamps = true;

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "BUS".$id;
            $model->update();
        });
    }

    /**
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'business_users');
    }


    public function business_settings()
    {
       return $this->hasOne(BusinessSettings::class);
    }

    /**
     * @return BelongsToMany
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'business_services');
    }
}
