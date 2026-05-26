<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // 🔥 AUTO SLUG SAAT CREATE & UPDATE
    protected static function boot()
    {
        parent::boot();

        // Berjalan saat Insert/Tambah Data
        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });

        // 🔥 TAMBAHAN: Berjalan saat Edit/Update Data
        static::updating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }
}