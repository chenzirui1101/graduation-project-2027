import { http } from '../request'
import type { GoodsDetail, GoodsItem, GoodsListParams } from './model'
import { mockGetGoodsInfo, mockGetGoodsList } from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getGoodsList(params: GoodsListParams = {}): Promise<GoodsItem[]> {
  return USE_MOCK ? mockGetGoodsList(params) : http.get<GoodsItem[]>('/goodslist', { params })
}

export function getGoodsInfo(id: number | string): Promise<GoodsDetail | null> {
  return USE_MOCK
    ? mockGetGoodsInfo(id)
    : http.get<GoodsDetail | null>('/goodsinfo', { params: { id } })
}
