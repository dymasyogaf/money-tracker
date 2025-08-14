<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Tambahin ini supaya bisa mass-assign data dari form
    protected $fillable = ['description', 'amount', 'category', 'type'];
}
