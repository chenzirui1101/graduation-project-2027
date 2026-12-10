<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Goods;
use App\Models\GoodsImage;
use Illuminate\Database\Seeder;

class GoodsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::whereNotNull('parent_id')->get()->keyBy('name');

        $goodsList = [
            [
                'category' => '儿童床品', 'name' => '儿童蚕丝被 100% 桑蚕丝 春秋款',
                'image' => '/images/top1.jpg', 'price' => 399.00, 'num' => 70, 'sales' => 98,
                'album' => ['/images/top1.jpg', '/images/new1.jpg'],
                'content' => '<h3>100% 儿童桑蚕丝被</h3><p>优选 A 类母婴级面料，6A 级桑蚕长丝填充，轻盈透气，亲肤柔软，适合春秋季节使用。</p><p><img src="/images/top1.jpg" alt="儿童蚕丝被"></p>',
            ],
            [
                'category' => '儿童玩具', 'name' => '儿童卡通积木玩具套装 益智拼装',
                'image' => '/images/top4.jpg', 'price' => 129.00, 'num' => 200, 'sales' => 456,
                'album' => ['/images/top4.jpg', '/images/top2.jpg'],
                'content' => '<h3>益智拼装积木</h3><p>大颗粒设计，边角圆润，色彩丰富，锻炼孩子动手能力与空间想象力，适合 3 岁以上儿童。</p>',
            ],
            [
                'category' => '儿童出行', 'name' => '儿童恐龙滑行车 四轮学步车',
                'image' => '/images/top2.jpg', 'price' => 199.00, 'num' => 80, 'sales' => 132,
                'album' => ['/images/top2.jpg', '/images/top5.jpg'],
                'content' => '<h3>萌趣恐龙造型</h3><p>加宽四轮设计，稳定防侧翻，静音轮不伤地板，陪伴宝宝快乐学步。</p>',
            ],
            [
                'category' => '儿童骑乘', 'name' => '儿童多功能滑板车 可坐可滑',
                'image' => '/images/top5.jpg', 'price' => 299.00, 'num' => 60, 'sales' => 87,
                'album' => ['/images/top5.jpg', '/images/top2.jpg'],
                'content' => '<h3>一车两用，陪伴成长</h3><p>可坐可滑两种模式，加厚踏板，高承重设计，适合 2-8 岁儿童户外骑行。</p>',
            ],
            [
                'category' => '懒人沙发', 'name' => '简约懒人沙发 单人位 可拆洗',
                'image' => '/images/new1.jpg', 'price' => 599.00, 'num' => 40, 'sales' => 52,
                'album' => ['/images/new1.jpg', '/images/top3.jpg'],
                'content' => '<h3>慵懒舒适，随心摆放</h3><p>高密度回弹海绵，柔软亲肤面料，可拆洗设计，客厅、卧室、阳台都适用。</p><p><img src="/images/new1.jpg" alt="懒人沙发"></p>',
            ],
            [
                'category' => '布艺家具', 'name' => '北欧风布艺沙发 客厅三人位',
                'image' => '/images/top3.jpg', 'price' => 1299.00, 'num' => 20, 'sales' => 31,
                'album' => ['/images/top3.jpg', '/images/new1.jpg'],
                'content' => '<h3>北欧简约设计</h3><p>实木框架，高回弹坐垫，可拆洗布套，为客厅增添温馨质感。</p>',
            ],
            [
                'category' => '男装', 'name' => '男士休闲夹克套装 春秋薄款',
                'image' => '/images/product1.png', 'price' => 299.00, 'num' => 60, 'sales' => 87,
                'album' => ['/images/product1.png', '/images/product4.png'],
                'content' => '<h3>简约百搭，舒适面料</h3><p>防风防泼水面料，立体剪裁，通勤休闲都合适，搭配休闲裤更显利落。</p>',
            ],
            [
                'category' => '女装', 'name' => '女士法式连衣裙 收腰显瘦',
                'image' => '/images/product2.png', 'price' => 359.00, 'num' => 45, 'sales' => 65,
                'album' => ['/images/product2.png', '/images/product3.png'],
                'content' => '<h3>优雅法式风格</h3><p>柔软亲肤面料，收腰设计，裙摆飘逸，通勤约会皆宜。</p>',
            ],
            [
                'category' => '套装', 'name' => '白色衬衫阔腿裤两件套 通勤套装',
                'image' => '/images/product3.png', 'price' => 259.00, 'num' => 70, 'sales' => 112,
                'album' => ['/images/product3.png', '/images/product2.png'],
                'content' => '<h3>轻松搞定通勤穿搭</h3><p>白色翻领衬衫搭配黑色阔腿裤，面料垂顺不易皱，简约又有气质。</p>',
            ],
            [
                'category' => '男装', 'name' => '男士格纹长袖衬衫 休闲百搭',
                'image' => '/images/product4.png', 'price' => 199.00, 'num' => 90, 'sales' => 143,
                'album' => ['/images/product4.png', '/images/product1.png'],
                'content' => '<h3>经典格纹，休闲百搭</h3><p>纯棉面料，亲肤透气，单穿或叠穿都合适，轻松打造休闲风格。</p>',
            ],
            [
                'category' => '鞋包配饰', 'name' => '儿童毛绒学步鞋 防滑软底',
                'image' => '/images/new4.jpg', 'price' => 89.00, 'num' => 150, 'sales' => 210,
                'album' => ['/images/new4.jpg'],
                'content' => '<h3>柔软呵护小脚丫</h3><p>毛绒鞋面，柔软防滑鞋底，魔术贴设计，方便宝宝穿脱。</p>',
            ],
            [
                'category' => '发饰发夹', 'name' => '珍珠发夹套装 简约百搭发饰',
                'image' => '/images/new3.jpg', 'price' => 39.00, 'num' => 300, 'sales' => 588,
                'album' => ['/images/new3.jpg'],
                'content' => '<h3>精致点缀，温柔日常</h3><p>多款珍珠发夹组合，金属材质不易褪色，适合日常通勤、约会与拍照造型。</p>',
            ],
            [
                'category' => '新鲜水果', 'name' => '新鲜红富士苹果 5 斤装 脆甜多汁',
                'image' => '/images/avatar2.jpg', 'price' => 49.00, 'num' => 500, 'sales' => 780,
                'album' => ['/images/avatar2.jpg'],
                'content' => '<h3>产地直采，新鲜到家</h3><p>果形端正，色泽红润，果肉脆甜多汁，冷链发货，坏果包赔。</p>',
            ],
            [
                'category' => '轻食沙拉', 'name' => '轻食蔬菜沙拉套餐 即食健身餐',
                'image' => '/images/avatar1.jpg', 'price' => 39.00, 'num' => 200, 'sales' => 331,
                'album' => ['/images/avatar1.jpg'],
                'content' => '<h3>低卡轻食，营养均衡</h3><p>多种新鲜蔬菜搭配，独立酱料包，开袋即食，适合健身与减脂人群。</p>',
            ],
            [
                'category' => '篮球运动', 'name' => '标准 7 号篮球 室内外通用',
                'image' => '/images/new2.jpg', 'price' => 129.00, 'num' => 120, 'sales' => 321,
                'album' => ['/images/new2.jpg'],
                'content' => '<h3>手感舒适，耐磨防滑</h3><p>标准 7 号规格，PU 材质，室内外通用，适合日常训练与比赛。</p>',
            ],
            [
                'category' => '家纺布艺', 'name' => '儿童蚕丝被 卡通印花款',
                'image' => '/images/top1.jpg', 'price' => 359.00, 'num' => 50, 'sales' => 41,
                'album' => ['/images/top1.jpg', '/images/top2.jpg'],
                'content' => '<h3>童趣印花，柔软亲肤</h3><p>卡通印花设计，100% 桑蚕丝填充，轻盈保暖，宝宝睡得更香甜。</p>',
            ],
        ];

        foreach ($goodsList as $index => $item) {
            $category = $categories->get($item['category']);

            if (! $category) {
                continue;
            }

            $goods = Goods::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category->id,
                    'image' => $item['image'],
                    'price' => $item['price'],
                    'num' => $item['num'],
                    'sales' => $item['sales'],
                    'content' => $item['content'],
                    'is_on_sale' => true,
                    'sort' => $index + 1,
                ]
            );

            foreach ($item['album'] as $albumIndex => $img) {
                GoodsImage::updateOrCreate(
                    ['goods_id' => $goods->id, 'img' => $img],
                    ['sort' => $albumIndex + 1]
                );
            }
        }
    }
}
