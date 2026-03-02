<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Design;
use App\Models\Category;
use Livewire\Attributes\Renderless; // تأكد من استيراد هذا
use Livewire\Attributes\On;
class DesignList extends Component
{
    use WithPagination;
    public $categoryId;
    public $sort;
    public $search;
    public $perPage = 8; // العدد المبدئي

    public function mount($categoryId = null,  $sort = 'latest', $search = null)
    {
        $this->categoryId = $categoryId;
        $this->sort = $sort;
        $this->search = $search;
    }

    public function loadMore()
    {
        $this->perPage += 8; // زيادة العدد عند الضغط
    }
    // #[Renderless]
    // public function incrementViewCount($designId)
    // {
    //     $sessionKey = 'viewed_design_' . $designId;

    //     // التحقق مما إذا كان المستخدم قد شاهد هذا التصميم في جلسته الحالية
    //     if (!session()->has($sessionKey)) {
    //         \App\Models\Design::where('id', $designId)->increment('view_count');

    //         // تخزين في الجلسة لمنع التكرار حتى يغلق المتصفح
    //         session()->put($sessionKey, true);
    //     }
    // }

    // #[Renderless]
    #[On('triggerIncrement')]
    public function incrementViewCount($designId)
    {
        $sessionKey = 'viewed_design_' . $designId;
        if (!session()->has($sessionKey)) {
            \App\Models\Design::where('id', $designId)->increment('view_count');
            session()->put($sessionKey, true);
        }
    }

    public function render()
    {
        $query = Design::query()->with(['media', 'categories']);

        if (!empty($this->search)) {
            $searchTerm = $this->search;

            // تنظيف بسيط للبحث لزيادة الذكاء (إزالة الـ التعريف مثلاً)
            $flexibleSearch = preg_replace('/^(ال)/', '', $searchTerm);

            $query->where(function ($q) use ($searchTerm, $flexibleSearch) {
                // أ. البحث في العنوان والوصف (FullText)
                $q->whereFullText(['title', 'description'], $searchTerm)
                    ->orWhere('title', 'LIKE', "%{$flexibleSearch}%")

                    // ب. الذكاء الإضافي: البحث في اسم التصنيف المرتبط
                    ->orWhereHas('categories', function ($catQuery) use ($searchTerm, $flexibleSearch) {
                        $catQuery->where('name', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('name', 'LIKE', "%{$flexibleSearch}%");
                    });
            });
        } elseif ($this->categoryId) {
            $query->whereHas('categories', function ($q) {
                $q->where('categories.id', $this->categoryId);
            });
        }

        // الفرز والترتيب
        $query = match ($this->sort) {
            'popular'  => $query->orderBy('view_count', 'desc'),
            'featured' => $query->where('is_featured', true)->orderByDesc('created_at'),
            default    => $query->orderByDesc('created_at'),
        };

        return view('livewire.design-list', [
            'designs' => $query->paginate($this->perPage)
        ]);
    }
}
