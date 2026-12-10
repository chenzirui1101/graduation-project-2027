import { http } from '../request'
import type { UserInfo } from './model'
import { mockGetUser } from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getUser(): Promise<UserInfo> {
  return USE_MOCK ? mockGetUser() : http.get<UserInfo>('/user')
}
