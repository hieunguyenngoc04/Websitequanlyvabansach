<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'biography',
        'avatar_url',
        'dob',
        'nationality',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('biography', 'like', '%' . $search . '%');
        })->when($filters['trash'] ?? null, function ($query) {
            $query->onlyTrashed();
        });
    }
}
