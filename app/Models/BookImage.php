<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'image_url',
        'alt_text',
        'sort_order',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
