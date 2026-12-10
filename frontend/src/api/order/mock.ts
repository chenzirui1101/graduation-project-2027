import type { OrderCreateParams, OrderItem } from './model'

let orders: OrderItem[] = [
  {
    id: 1,
    order_no: 'WS202612011030ABCD',
    price: 528,
    note: '请尽快发货，谢谢',
    is_pay: true,
    is_cancel: false,
    status_text: '已支付',
    address_name: '张三',
    address_tel: '13888888888',
    address_area: '北京市-北京市-东城区',
    address_detail: '东长安街 100 号',
    created_at: '2026-12-01 10:30:00',
    updated_at: '2026-12-01 10:32:00',
    user_order_goods: [
      {
        id: 1,
        goods_id: 1,
        count: 1,
        price: 399,
        goods_goods: {
          id: 1,
          name: '儿童蚕丝被 100% 桑蚕丝 春秋款',
          image: '/images/top1.jpg',
          price: 399,
        },
      },
      {
        id: 2,
        goods_id: 2,
        count: 1,
        price: 129,
        goods_goods: {
          id: 2,
          name: '儿童卡通积木玩具套装 益智拼装',
          image: '/images/top4.jpg',
          price: 129,
        },
      },
    ],
  },
  {
    id: 2,
    order_no: 'WS202612050915EFGH',
    price: 677,
    note: '',
    is_pay: false,
    is_cancel: false,
    status_text: '待支付',
    address_name: '张三',
    address_tel: '13888888888',
    address_area: '北京市-北京市-东城区',
    address_detail: '东长安街 100 号',
    created_at: '2026-12-05 09:15:00',
    updated_at: '2026-12-05 09:15:00',
    user_order_goods: [
      {
        id: 3,
        goods_id: 5,
        count: 1,
        price: 599,
        goods_goods: {
          id: 5,
          name: '简约懒人沙发 单人位 可拆洗',
          image: '/images/new1.jpg',
          price: 599,
        },
      },
      {
        id: 4,
        goods_id: 12,
        count: 2,
        price: 39,
        goods_goods: {
          id: 12,
          name: '珍珠发夹套装 简约百搭发饰',
          image: '/images/new3.jpg',
          price: 39,
        },
      },
    ],
  },
]

function delay<T>(data: T, ms = 250): Promise<T> {
  return new Promise((resolve) => {
    setTimeout(() => resolve(data), ms)
  })
}

function nowText(): string {
  const now = new Date()
  const pad = (value: number) => String(value).padStart(2, '0')
  return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`
}

export function mockGetOrderList(): Promise<OrderItem[]> {
  return delay(orders.map((item) => ({ ...item })))
}

export function mockGetOrderDetail(id: number): Promise<OrderItem | null> {
  return delay(orders.find((item) => item.id === Number(id)) ?? null)
}

export function mockCreateOrder(params: OrderCreateParams): Promise<number> {
  const id = Math.max(0, ...orders.map((item) => item.id)) + 1
  const order: OrderItem = {
    id,
    order_no: `WS2026${String(id).padStart(8, '0')}`,
    price: 0,
    note: params.note ?? '',
    is_pay: false,
    is_cancel: false,
    status_text: '待支付',
    address_name: '张三',
    address_tel: '13888888888',
    address_area: '北京市-北京市-东城区',
    address_detail: '东长安街 100 号',
    created_at: nowText(),
    updated_at: nowText(),
    user_order_goods: [],
  }

  orders = [order, ...orders]

  return delay(id)
}

export function mockCancelOrder(id: number): Promise<boolean> {
  const order = orders.find((item) => item.id === Number(id))
  if (order) {
    order.is_cancel = true
    order.status_text = '已取消'
  }
  return delay(true)
}

export function mockPayOrder(id: number): Promise<boolean> {
  const order = orders.find((item) => item.id === Number(id))
  if (order) {
    order.is_pay = true
    order.status_text = '已支付'
  }
  return delay(true)
}
