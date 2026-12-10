<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['title' => '微商城 · 好物狂欢季', 'image' => '/images/banner1.jpg', 'sort' => 1],
            ['title' => '新品上市 · 抢先体验', 'image' => '/images/banner2.jpg', 'sort' => 2],
            ['title' => '品质生活 · 精选推荐', 'image' => '/images/new1.jpg', 'sort' => 3],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['image' => $banner['image']],
                ['title' => $banner['title'], 'sort' => $banner['sort'], 'is_active' => true]
            );
        }
    }
}
