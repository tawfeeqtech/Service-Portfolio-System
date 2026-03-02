<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Design;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // public function show(string $slug): View
    // {
    //     $category = Category::where('slug', $slug)->with('parent')->firstOrFail();
    //     $sort = request()->input('sort', 'latest');

    //     $query = Design::whereHas('categories', function ($q) use ($category) {
    //         $q->where('categories.id', $category->id);
    //     });

    //     switch ($sort) {
    //         case 'popular':
    //             $query->orderBy('view_count', 'desc');
    //             break;
    //         case 'featured':
    //             $query->where('is_featured', true)->orderByDesc('created_at');
    //             break;
    //         default:
    //             $query->orderByDesc('created_at');
    //     }

    //     $designs = $query->paginate(24);

    //     $allMainCategories = Category::with('children')->whereNull('parent_id')->get();

    //     return view('frontend.category', compact('category', 'designs', 'allMainCategories', 'sort'));
    // }
    public function show(string $slug): View
    {
        $category = Category::where('slug', $slug)->with('parent')->firstOrFail();
        $searchQuery = request()->input('q');
        $sort = request()->input('sort', 'latest');

        $query = Design::whereHas('categories', function ($q) use ($category) {
            $q->where('categories.id', $category->id);
        })->with('media'); // تحميل الميديا مسبقاً لمنع بطء الصور

        if (!empty($searchQuery)) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('title', 'LIKE', "%{$searchQuery}%")
                    ->orWhere('description', 'LIKE', "%{$searchQuery}%");
            });
        }

        // الفرز
        $query = match ($sort) {
            'popular' => $query->orderBy('view_count', 'desc'),
            'featured' => $query->where('is_featured', true)->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        // تحميل علاقات الصور
        $designs = $query->paginate(8)->withQueryString();

        // $allMainCategories = Category::with('children')->whereNull('parent_id')->get();
        $allMainCategories = Category::whereNull('parent_id')
            ->withCount('designs')
            ->with(['children' => fn($q) => $q->withCount('designs')->orderBy('designs_count', 'desc')])
            ->orderBy('designs_count', 'desc')
            ->get();
        return view('frontend.category', compact('category', 'designs', 'allMainCategories', 'sort', 'searchQuery'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $sort = $request->input('sort', 'latest');

        if (empty($query)) return redirect()->route('home');

        // 1. استخراج التصنيف المناسب (الذكاء المضاف سابقاً)
        $categoryBySearch = Category::whereNotNull('parent_id')
            ->where('name', 'LIKE', "%{$query}%")
            ->first();

        $designsQuery = Design::whereFullText(['title', 'description'], $query)
            ->with(['media', 'categories']);

        $mostFrequentCategory = null;
        if ($categoryBySearch) {
            $mostFrequentCategory = $categoryBySearch;
        } else {
            $sampleDesigns = (clone $designsQuery)->limit(20)->get();
            $mostFrequentCategory = $sampleDesigns->pluck('categories')->flatten()
                ->whereNotNull('parent_id')
                ->groupBy('id')
                ->sortByDesc(fn($group) => $group->count())
                ->first()
                ?->first();
        }

        // 2. تطبيق الفرز والـ Pagination
        $designsQuery = match ($sort) {
            'popular' => $designsQuery->where('created_at', '>=', now()->subMonths(3))
                ->orderByRaw('LOG10(view_count + 1) + (UNIX_TIMESTAMP(created_at) / 450000) DESC'),

            'featured' => $designsQuery->where('is_featured', true)
                ->orderByDesc('created_at'),

            default => $designsQuery->orderByDesc('created_at'),
        };

        // 3. [تعديل الترتيب هنا] جلب التصنيفات للسيدبار بنفس منطق دالة show تماماً
        $allMainCategories = Category::whereNull('parent_id')
            ->withCount('designs')
            ->with(['children' => function ($q) {
                // ترتيب الأبناء حسب عدد التصاميم تنازلياً
                $q->withCount('designs')->orderBy('designs_count', 'desc');
            }])
            ->orderBy('designs_count', 'desc') // ترتيب الآباء حسب عدد التصاميم تنازلياً
            ->get();

        return view('frontend.category', [
            'category' => $mostFrequentCategory,
            'categoryName' => 'نتائج البحث عن: ' . $query,
            'isSearchResult' => true,
            'designs' => $designsQuery->paginate(12)->withQueryString(),
            'allMainCategories' => $allMainCategories, // التصنيفات الآن مرتبة بشكل صحيح
            'sort' => $sort,
            'searchQuery' => $query
        ]);
    }
}
