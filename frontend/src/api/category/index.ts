import { http } from '../request'
import type { CategoryItem } from './model'
import { mockGetCategoryList } from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getCategoryList(): Promise<CategoryItem[]> {
  return USE_MOCK ? mockGetCategoryList() : http.get<CategoryItem[]>('/category')
}
