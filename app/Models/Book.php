<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Book extends Model
{
    protected $fillable = ['judul','penulis','tahun_terbit'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }

}