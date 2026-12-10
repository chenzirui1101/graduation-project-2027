import type { CategoryItem } from './model'

const categories: CategoryItem[] = [
  {
    id: 1,
    name: '母婴用品',
    image: '/icon/menu1.png',
    allchildren: [
      { id: 2, name: '儿童床品', image: '/images/top1.jpg' },
      { id: 3, name: '儿童玩具', image: '/images/top4.jpg' },
      { id: 4, name: '儿童出行', image: '/images/top2.jpg' },
      { id: 5, name: '儿童骑乘', image: '/images/top5.jpg' },
    ],
  },
  {
    id: 6,
    name: '家居生活',
    image: '/icon/menu2.png',
    allchildren: [
      { id: 7, name: '懒人沙发', image: '/images/new1.jpg' },
      { id: 8, name: '布艺家具', image: '/images/top3.jpg' },
      { id: 9, name: '家纺布艺', image: '/images/top1.jpg' },
    ],
  },
  {
    id: 10,
    name: '服饰鞋包',
    image: '/icon/menu3.png',
    allchildren: [
      { id: 11, name: '男装', image: '/images/product1.png' },
      { id: 12, name: '女装', image: '/images/product2.png' },
      { id: 13, name: '套装', image: '/images/product3.png' },
      { id: 14, name: '鞋包配饰', image: '/images/new4.jpg' },
    ],
  },
  {
    id: 15,
    name: '食品生鲜',
    image: '/icon/menu4.png',
    allchildren: [
      { id: 16, name: '新鲜水果', image: '/images/avatar2.jpg' },
      { id: 17, name: '轻食沙拉', image: '/images/avatar1.jpg' },
    ],
  },
  {
    id: 18,
    name: '运动户外',
    image: '/icon/menu5.png',
    allchildren: [
      { id: 19, name: '篮球运动', image: '/images/new2.jpg' },
      { id: 20, name: '运动服饰', image: '/images/product4.png' },
    ],
  },
  {
    id: 21,
    name: '美妆饰品',
    image: '/icon/menu6.png',
    allchildren: [
      { id: 22, name: '发饰发夹', image: '/images/new3.jpg' },
      { id: 23, name: '儿童鞋袜', image: '/images/new4.jpg' },
    ],
  },
]

export function mockGetCategoryList(): Promise<CategoryItem[]> {
  return new Promise((resolve) => {
    setTimeout(() => resolve(categories), 200)
  })
}
