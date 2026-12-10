import type { OrderItem } from '@/api/order/model'

export const orderFlowSteps = [
  { title: '提交订单', description: '订单已创建' },
  { title: '支付订单', description: '完成在线支付' },
  { title: '确认收货', description: '等待商家发货' },
]

export function flowCurrent(order: OrderItem): number {
  if (order.is_cancel) {
    return 0
  }
  return order.is_pay ? 2 : 1
}
