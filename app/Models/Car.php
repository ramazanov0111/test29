<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'brand_id',
        'model_id',
        'release',
        'mileage',
        'color',
    ];

    protected $casts = [
        'release' => 'integer',
        'mileage' => 'integer',
        'color' => 'string'
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function brand(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CarBrand::class, 'id', 'brand_id');
    }

    public function model(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CarModel::class, 'id', 'model_id');
    }
}
