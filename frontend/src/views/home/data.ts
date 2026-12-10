export interface HomeMenuItem {
  text: string
  icon: string
  to: string
}

export const homeMenus: HomeMenuItem[] = [
  { text: '今日爆款', icon: '/icon/menu1.png', to: '/goodslist' },
  { text: '好物分享', icon: '/icon/menu2.png', to: '/goodslist?keyword=积木' },
  { text: '推荐购买', icon: '/icon/menu3.png', to: '/goodslist' },
  { text: '购物心得', icon: '/icon/menu4.png', to: '/message' },
  { text: '直播专区', icon: '/icon/menu5.png', to: '/message' },
  { text: '签到中心', icon: '/icon/menu6.png', to: '/user' },
  { text: '值得购买', icon: '/icon/menu7.png', to: '/goodslist' },
  { text: '每日优惠', icon: '/icon/menu8.png', to: '/goodslist?keyword=连衣裙' },
  { text: '充值中心', icon: '/icon/menu9.png', to: '/user' },
  { text: '我的客服', icon: '/icon/menu10.png', to: '/message' },
]

export const homeServices = [
  { title: '正品保障', desc: '品牌授权 假一赔十' },
  { title: '极速发货', desc: '48 小时内发货' },
  { title: '七天无理由', desc: '放心购 无忧退' },
  { title: '售后无忧', desc: '专属客服 在线解答' },
]

export const fallbackBanner = {
  id: 0,
  title: '微商城 · 品质好物',
  image: '/images/banner1.jpg',
}
