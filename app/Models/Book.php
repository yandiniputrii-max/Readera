<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'author',
        'publisher',
        'cover',
        'stock',
        'description',
        'status',
        'published_at',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }
    
    public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorites');
}

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAvailabilityAttribute()
    {
        return $this->stock > 0 ? 'Tersedia' : 'Habis';
    }
}
