<?php

namespace App\Models;

use App\Support\Img;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'logo_url'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** baseURL + logo_url */
    public function getLogoAttribute(): string
    {
        return Img::url($this->logo_url);
    }
}
