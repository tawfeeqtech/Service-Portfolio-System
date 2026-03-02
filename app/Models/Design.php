<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Design extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'view_count',
        'is_featured',
        'cover_media_id'
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }


    // استرجاع صورة الغلاف
    public function getCoverImageAttribute()
    {
        // return $this->getFirstMedia('project_images', ['is_cover' => true]);

        return $this->getLastMedia('project_images');
    }

    // استرجاع جميع الصور
    public function getAllImagesAttribute()
    {
        return $this->getMedia('project_images');
    }

    // Scope للفلترة السريعة
    public function scopeActive($query)
    {
        return $query->whereHas('categories', function ($q) {
            $q->where('is_active', true);
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('project_images')
            ->withResponsiveImages(); // ميزة رهيبة من Spatie لتحسين الأداء
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(400)
            ->height(400)
            ->sharpen(10)
            ->format('webp') // الطريقة الصحيحة للإصدارات الجديدة
            ->nonQueued();
    }
    // علاقة مباشرة مع الميديا لجلب صورة الغلاف بـ Query واحد
    public function coverMedia()
    {
        return $this->belongsTo(\Spatie\MediaLibrary\MediaCollections\Models\Media::class, 'cover_media_id');
    }

    public function getCoverImageUrl()
    {
        if ($this->cover_media_id) {
            // إذا كنت ستستخدم عمود cover_media_id
            return $this->coverMedia?->getUrl('thumb');
        }
        // كخطة بديلة: أول صورة في المجموعة
        return $this->getFirstMediaUrl('project_images', 'thumb') ?: asset('placeholder.jpg');
    }
}
