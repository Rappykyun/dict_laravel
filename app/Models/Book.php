<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Author;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author_id',
        'genre',
        'publication_year',
        'img_path',
    ];


    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }
}
