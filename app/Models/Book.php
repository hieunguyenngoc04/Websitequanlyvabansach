<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'author_id',
        'publisher_id',
        'title',
        'slug',
        'sku',
        'isbn',
        'summary',
        'description',
        'original_price',
        'selling_price',
        'stock_quantity',
        'cover_image',
        'publication_year',
        'pages',
        'format',
        'weight',
        'dimensions',
        'view_count',
        'is_active',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }

    public function images()
    {
        return $this->hasMany(BookImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('isbn', 'like', '%' . $search . '%');
            });
        })->when($filters['category_id'] ?? null, function ($query, $category_id) {
            $query->whereHas('categories', function ($q) use ($category_id) {
                $q->where('categories.id', $category_id);
            });
        })->when($filters['author_id'] ?? null, function ($query, $author_id) {
            $query->where('author_id', $author_id);
        })->when($filters['publisher_id'] ?? null, function ($query, $publisher_id) {
            $query->where('publisher_id', $publisher_id);
        })->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('is_active', $status === 'active');
        })->when($filters['stock'] ?? null, function ($query, $stock) {
            if ($stock === 'low') {
                $query->where('stock_quantity', '<=', 10)->where('stock_quantity', '>', 0);
            } elseif ($stock === 'out') {
                $query->where('stock_quantity', '<=', 0);
            }
        })->when($filters['trash'] ?? null, function ($query) {
            $query->onlyTrashed();
        });
    }
}
