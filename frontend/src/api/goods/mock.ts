import type { GoodsDetail, GoodsItem } from './model'

const goodsList: GoodsItem[] = [
  { id: 16, name: '儿童蚕丝被 卡通印花款', image: '/images/top1.jpg', price: 359, num: 50, sales: 41 },
  { id: 15, name: '标准 7 号篮球 室内外通用', image: '/images/new2.jpg', price: 129, num: 120, sales: 321 },
  { id: 14, name: '轻食蔬菜沙拉套餐 即食健身餐', image: '/images/avatar1.jpg', price: 39, num: 200, sales: 331 },
  { id: 13, name: '新鲜红富士苹果 5 斤装 脆甜多汁', image: '/images/avatar2.jpg', price: 49, num: 500, sales: 780 },
  { id: 12, name: '珍珠发夹套装 简约百搭发饰', image: '/images/new3.jpg', price: 39, num: 300, sales: 588 },
  { id: 11, name: '儿童毛绒学步鞋 防滑软底', image: '/images/new4.jpg', price: 89, num: 150, sales: 210 },
  { id: 10, name: '男士格纹长袖衬衫 休闲百搭', image: '/images/product4.png', price: 199, num: 90, sales: 143 },
  { id: 9, name: '白色衬衫阔腿裤两件套 通勤套装', image: '/images/product3.png', price: 259, num: 70, sales: 112 },
  { id: 8, name: '女士法式连衣裙 收腰显瘦', image: '/images/product2.png', price: 359, num: 45, sales: 65 },
  { id: 7, name: '男士休闲夹克套装 春秋薄款', image: '/images/product1.png', price: 299, num: 60, sales: 87 },
  { id: 6, name: '北欧风布艺沙发 客厅三人位', image: '/images/top3.jpg', price: 1299, num: 20, sales: 31 },
  { id: 5, name: '简约懒人沙发 单人位 可拆洗', image: '/images/new1.jpg', price: 599, num: 40, sales: 52 },
  { id: 4, name: '儿童多功能滑板车 可坐可滑', image: '/images/top5.jpg', price: 299, num: 60, sales: 87 },
  { id: 3, name: '儿童恐龙滑行车 四轮学步车', image: '/images/top2.jpg', price: 199, num: 80, sales: 132 },
  { id: 2, name: '儿童卡通积木玩具套装 益智拼装', image: '/images/top4.jpg', price: 129, num: 200, sales: 456 },
  { id: 1, name: '儿童蚕丝被 100% 桑蚕丝 春秋款', image: '/images/top1.jpg', price: 399, num: 70, sales: 98 },
]

function delay<T>(data: T, ms = 250): Promise<T> {
  return new Promise((resolve) => {
    setTimeout(() => resolve(data), ms)
  })
}

export function mockGetGoodsList(params: {
  category_id?: number | string
  last_id?: number | string
  keyword?: string
}): Promise<GoodsItem[]> {
  let list = [...goodsList]

  if (params.keyword) {
    list = list.filter((item) => item.name.includes(String(params.keyword)))
  }

  const lastId = Number(params.last_id || 0)
  if (lastId > 0) {
    list = list.filter((item) => item.id < lastId)
  }

  return delay(list.slice(0, 10))
}

export function mockGetGoodsInfo(id: number | string): Promise<GoodsDetail | null> {
  const goods = goodsList.find((item) => item.id === Number(id))

  if (!goods) {
    return delay(null)
  }

  return delay({
    ...goods,
    content: `<h3>${goods.name}</h3><p>这里是商品的详细介绍，包含材质、规格、使用说明与售后保障。</p><p><img src="${goods.image}" alt="${goods.name}"></p>`,
    album: [
      { id: 1, img: goods.image },
      { id: 2, img: goods.image },
    ],
  })
}
