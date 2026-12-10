import { http } from '../request'
import type { CartGoods } from './model'
import { mockGetCartList } from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getCartList(ids: number[]): Promise<CartGoods[]> {
  return USE_MOCK
    ? mockGetCartList(ids)
    : http.get<CartGoods[]>('/shopcart', { params: { ids: ids.join(',') } })
}
