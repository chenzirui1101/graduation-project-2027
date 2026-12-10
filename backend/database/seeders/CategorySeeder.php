<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            [
                'name' => '母婴用品',
                'image' => '/icon/menu1.png',
                'children' => [
                    ['name' => '儿童床品', 'image' => '/images/top1.jpg'],
                    ['name' => '儿童玩具', 'image' => '/images/top4.jpg'],
                    ['name' => '儿童出行', 'image' => '/images/top2.jpg'],
                    ['name' => '儿童骑乘', 'image' => '/images/top5.jpg'],
                ],
            ],
            [
                'name' => '家居生活',
                'image' => '/icon/menu2.png',
                'children' => [
                    ['name' => '懒人沙发', 'image' => '/images/new1.jpg'],
                    ['name' => '布艺家具', 'image' => '/images/top3.jpg'],
                    ['name' => '家纺布艺', 'image' => '/images/top1.jpg'],
                ],
            ],
            [
                'name' => '服饰鞋包',
                'image' => '/icon/menu3.png',
                'children' => [
                    ['name' => '男装', 'image' => '/images/product1.png'],
                    ['name' => '女装', 'image' => '/images/product2.png'],
                    ['name' => '套装', 'image' => '/images/product3.png'],
                    ['name' => '鞋包配饰', 'image' => '/images/new4.jpg'],
                ],
            ],
            [
                'name' => '食品生鲜',
                'image' => '/icon/menu4.png',
                'children' => [
                    ['name' => '新鲜水果', 'image' => '/images/avatar2.jpg'],
                    ['name' => '轻食沙拉', 'image' => '/images/avatar1.jpg'],
                ],
            ],
            [
                'name' => '运动户外',
                'image' => '/icon/menu5.png',
                'children' => [
                    ['name' => '篮球运动', 'image' => '/images/new2.jpg'],
                    ['name' => '运动服饰', 'image' => '/images/product4.png'],
                ],
            ],
            [
                'name' => '美妆饰品',
                'image' => '/icon/menu6.png',
                'children' => [
                    ['name' => '发饰发夹', 'image' => '/images/new3.jpg'],
                    ['name' => '儿童鞋袜', 'image' => '/images/new4.jpg'],
                ],
            ],
        ];

        foreach ($tree as $index => $item) {
            $parent = Category::updateOrCreate(
                ['parent_id' => null, 'name' => $item['name']],
                ['image' => $item['image'], 'sort' => $index + 1, 'is_active' => true]
            );

            foreach ($item['children'] as $childIndex => $child) {
                Category::updateOrCreate(
                    ['parent_id' => $parent->id, 'name' => $child['name']],
                    ['image' => $child['image'], 'sort' => $childIndex + 1, 'is_active' => true]
                );
            }
        }
    }
}
