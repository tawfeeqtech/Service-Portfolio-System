<?php

namespace App\View\Composers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryComposer
{
    public function compose(View $view)
    {
        $allMainCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            // 1. حساب عدد الأقسام الفرعية لكل أب
            ->withCount('children')
            // 2. جلب الأبناء مرتبين حسب عدد تصاميمهم (كما في كودك الأصلي)
            ->with(['children' => function ($q) {
                $q->where('is_active', true)
                    ->withCount('designs')
                    ->withSum('designs', 'view_count') // جلب مجموع المشاهدات
                    ->orderByDesc('designs_count');
            }])
            // 3. الترتيب: الأب الذي يملك أقسام فرعية أكثر يظهر أولاً
            ->orderByDesc('children_count')
            ->get();

        $view->with('mainCategories', $allMainCategories);
    }
}
