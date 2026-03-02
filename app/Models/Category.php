<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'parent_id', 'is_active', 'order', 'icon'];

    // protected static function booted()
    // {
    //     static::addGlobalScope('order', function ($builder) {
    //         $builder->orderBy('order', 'DESC');
    //     });
    // }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function designs(): BelongsToMany
    {
        return $this->belongsToMany(Design::class);
    }

    public function getDesignsCountAttribute()
    {
        return $this->designs()->count();
    }

    public function allDesigns()
    {
        // جلب ID التصنيف الحالي وكل التصنيفات الفرعية التابعة له
        $categoryIds = $this->children()->pluck('id')->push($this->id);

        return Design::whereHas('categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds);
        });
    }
}
