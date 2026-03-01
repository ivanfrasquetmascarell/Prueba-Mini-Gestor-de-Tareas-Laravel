<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'completed',
        'category_id',
        'order',
    ];

    protected $casts = [
        'completed' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}