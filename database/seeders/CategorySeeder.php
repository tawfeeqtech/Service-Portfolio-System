<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'تصميم سوشيال ميديا',
                'children' => [
                    'تصاميم مطاعم',
                    'تصاميم ملابس',
                    'تصاميم العطور',
                    'تصاميم التجميل',
                    'تصاميم عملات رقمية',
                    'تصاميم مجوهرات',
                    'تصاميم الكترونيات',
                    'تصاميم عقارات',
                    'تصاميم سيارات',
                    'تصاميم ساعات',
                    'تصاميم الاثاث',
                    'تصاميم العروض',
                    'تصاميم اليوم الوطني',
                    'تصاميم المناسبات والأعياد',
                ]
            ],
            [
                'name' => 'تصميم الهوية البصرية',
                'children' => [
                    'تصميم اللوجو',
                ]
            ],
            [
                'name' => 'UX / UI تصميم',
                'children' => [
                    'تصميم تطبيقات الموبايل',
                    'تصميم مواقع الويب',
                    'تصميم صفحات الهبوط',
                    'تصميم لوحات التحكم',
                ]
            ],
            [
                'name' => 'تصميم الطباعة و النشر',
                'children' => [
                    'لوحات أعلانية',
                    'بزنس كارد',
                    'تغليفات',
                    'بروشور',
                    'تصميم مينيو',
                    'رول أب',
                ]
            ],
        ];

        foreach ($categories as $item) {
            $mainCategory = Category::create([
                'name' => $item['name'],
                'slug' => $this->makeArabicSlug($item['name']),
                'parent_id' => null,
            ]);

            foreach ($item['children'] ?? [] as $childName) {
                Category::create([
                    'name' => $childName,
                    'slug' => $this->makeArabicSlug($childName),
                    'parent_id' => $mainCategory->id,
                ]);
            }
        }
    }

    private function makeArabicSlug(string $name): string
    {
        // استبدال المسافات بـ داش
        $slug = str_replace(' ', '-', $name);
        // استبدال الحروف الخاصة
        $slug = preg_replace('/[^أ-ي\-0-9]/u', '', $slug);
        return trim($slug, '-');
    }
}
