export const userBackground = '/icon/user_head_bg.png'

export interface QuickLink {
  key: 'order' | 'address' | 'cart' | 'message'
  title: string
  desc: string
  to: string
}

export const userQuickLinks: QuickLink[] = [
  { key: 'order', title: '全部订单', desc: '查看订单状态与详情', to: '/order/list' },
  { key: 'address', title: '我的地址', desc: '管理收货地址', to: '/user/address' },
  { key: 'cart', title: '购物车', desc: '继续未完成的购物', to: '/cart' },
  { key: 'message', title: '消息中心', desc: '查看店铺与系统消息', to: '/message' },
]

export const userServiceItems = [
  { label: '待支付', key: 'pending' },
  { label: '待发货', key: 'shipping' },
  { label: '待收货', key: 'receiving' },
  { label: '已完成', key: 'finished' },
]
