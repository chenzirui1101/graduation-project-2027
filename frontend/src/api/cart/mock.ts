import type { CartGoods } from './model'

const goodsPool: CartGoods[] = [
  { id: 1, name: '儿童蚕丝被 100% 桑蚕丝 春秋款', image: '/images/top1.jpg', price: 399, num: 70 },
  { id: 2, name: '儿童卡通积木玩具套装 益智拼装', image: '/images/top4.jpg', price: 129, num: 200 },
  { id: 3, name: '儿童恐龙滑行车 四轮学步车', image: '/images/top2.jpg', price: 199, num: 80 },
  { id: 5, name: '简约懒人沙发 单人位 可拆洗', image: '/images/new1.jpg', price: 599, num: 40 },
  { id: 7, name: '男士休闲夹克套装 春秋薄款', image: '/images/product1.png', price: 299, num: 60 },
  { id: 8, name: '女士法式连衣裙 收腰显瘦', image: '/images/product2.png', price: 359, num: 45 },
  { id: 12, name: '珍珠发夹套装 简约百搭发饰', image: '/images/new3.jpg', price: 39, num: 300 },
  { id: 13, name: '新鲜红富士苹果 5 斤装 脆甜多汁', image: '/images/avatar2.jpg', price: 49, num: 500 },
]

export function mockGetCartList(ids: number[]): Promise<CartGoods[]> {
  const list = goodsPool.filter((item) => ids.includes(item.id))

  return new Promise((resolve) => {
    setTimeout(() => resolve(list), 250)
  })
}
