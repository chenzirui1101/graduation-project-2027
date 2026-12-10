import type { OrderItem } from '@/api/order/model'

export const orderEmptyImage = '/icon/cart_empty.png'

export function statusColor(order: OrderItem): string {
  if (order.is_cancel) {
    return 'default'
  }
  if (order.is_pay) {
    return 'green'
  }
  return 'orange'
}

export function statusText(order: OrderItem): string {
  if (order.is_cancel) {
    return '已取消'
  }
  if (order.is_pay) {
    return '已支付'
  }
  return '待支付'
}
