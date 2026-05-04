<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Design extends Model
{
    protected $fillable = ['category_id', 'title', 'image', 'description', 'views_count'];

    /**
     * علاقة التصميم بالقسم: التصميم ينتمي لقسم واحد فقط
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}