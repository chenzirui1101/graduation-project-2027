import { http } from '../request'
import type { OrderCreateParams, OrderItem } from './model'
import {
  mockCancelOrder,
  mockCreateOrder,
  mockGetOrderDetail,
  mockGetOrderList,
  mockPayOrder,
} from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getOrderList(): Promise<OrderItem[]> {
  return USE_MOCK ? mockGetOrderList() : http.get<OrderItem[]>('/order/list')
}

export function getOrderDetail(id: number | string): Promise<OrderItem | null> {
  return USE_MOCK
    ? mockGetOrderDetail(Number(id))
    : http.get<OrderItem | null>('/order/show', { params: { id } })
}

export function createOrder(params: OrderCreateParams): Promise<number> {
  return USE_MOCK ? mockCreateOrder(params) : http.post<number>('/order/create', params)
}

export function cancelOrder(id: number | string): Promise<boolean> {
  return USE_MOCK
    ? mockCancelOrder(Number(id))
    : http.post<boolean>('/order/cancel', { id })
}

export function payOrder(id: number | string): Promise<boolean> {
  return USE_MOCK ? mockPayOrder(Number(id)) : http.post<boolean>('/order/pay', { id })
}
