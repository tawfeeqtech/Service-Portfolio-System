<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // $mainCategories = Category::with('children')->whereNull('parent_id')->get();
        // الترتيب الصحيح في Controller
        // $mainCategories = Category::whereNull('parent_id')
        //     ->reorder()
        //     ->withCount('children as subs_count')
        //     ->orderByDesc('subs_count')
        //     ->with(['children' => function ($query) {
        //         $query->withCount('designs')
        //             // نحدد الجدول والحقل بدقة لضمان عملها مع BelongsToMany
        //             ->withSum('designs as designs_sum_view_count', 'view_count');
        //     }])
        //     ->get();


        // dd($mainCategories->pluck('subs_count', 'name')->toArray());
        // هذا السطر سيطبع لك أسماء الأقسام الفرعية ومجموع مشاهداتها لأول قسم رئيسي
        // dd($mainCategories->first()->children->pluck('designs_sum_view_count', 'name')->toArray());
        // return view('frontend.home', compact('mainCategories'));
        return view('frontend.home');
    }
}
