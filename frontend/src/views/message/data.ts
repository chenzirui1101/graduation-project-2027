export interface MessageItem {
  id: number
  avatar: string
  title: string
  time: string
  label: string
  content: string
  unread: boolean
}

export const messageList: MessageItem[] = [
  {
    id: 1,
    avatar: '/images/avatar1.jpg',
    title: '食品旗舰店',
    time: '星期一',
    label: '您有一条店铺消息',
    content: '亲爱的顾客您好，您关注的食品旗舰店上新啦！本周精选坚果礼盒、进口车厘子，下单立减 20 元，欢迎进店选购。',
    unread: true,
  },
  {
    id: 2,
    avatar: '/images/avatar2.jpg',
    title: '水果旗舰店',
    time: '星期二',
    label: '亲爱的果粉：',
    content: '亲爱的果粉：新一季砂糖橘、粑粑柑已经到店，产地直采，冷链发货。点击进入店铺即可领取 5 元无门槛优惠券。',
    unread: true,
  },
  {
    id: 3,
    avatar: '/images/avatar3.png',
    title: '订阅号消息',
    time: '星期日',
    label: '水果旗舰店：【新到水果新品————粑粑柑、砂糖橘】',
    content: '水果旗舰店：【新到水果新品————粑粑柑、砂糖橘】当季鲜果，皮薄多汁，欢迎下单品尝。',
    unread: false,
  },
  {
    id: 4,
    avatar: '/images/avatar4.png',
    title: '消息号内容',
    time: '星期一',
    label: '食品旗舰店：大量新品到货，速来选购',
    content: '食品旗舰店：大量新品到货，速来选购！每日坚果、初榨橄榄油、挂耳咖啡等热销商品均已补货。',
    unread: false,
  },
  {
    id: 5,
    avatar: '/icon/avatar_default.png',
    title: '系统通知',
    time: '昨天',
    label: '您的订单已发货',
    content: '您的订单已由顺丰速运揽收，运单号 SF1234567890，预计 2-3 天送达，请保持电话畅通。',
    unread: true,
  },
]
