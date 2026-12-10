import { http } from '../request'
import type { BannerItem } from './model'
import { mockGetImglist } from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getImglist(): Promise<BannerItem[]> {
  return USE_MOCK ? mockGetImglist() : http.get<BannerItem[]>('/imglist')
}
