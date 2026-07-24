<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['item_id', 'type', 'quantity', 'notes', 'user_id'];

    // Relasi ke tabel Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Relasi ke tabel User (siapa yang mencatat)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}