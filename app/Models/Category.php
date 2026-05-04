<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    // الحقول المسموح بتعبئتها (بناءً على الـ Migration الخاص بك)
    protected $fillable = ['name_ar', 'name_en', 'parent_id'];

    /**
     * علاقة القسم بتصاميمه: القسم الواحد يحتوي على عدة تصاميم
     */
    public function designs(): HasMany
    {
        return $this->hasMany(Design::class);
    }

    /**
     * علاقة القسم "الابن" بالقسم "الأب" (الربط الذاتي)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * علاقة القسم "الأب" بأقسامه الفرعية
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    } 
    public function subcategories() {
    return $this->hasMany(Category::class, 'parent_id');
}
}