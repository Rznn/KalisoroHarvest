<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'image_first',
        'image_second',
        'description_first',
        'description_second',
    ];

    public function categories()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
