<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    // Relasi: Satu kategori bisa memiliki banyak barang (items)
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}