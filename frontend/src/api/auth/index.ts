import { http } from '../request'
import type { AuthResult, LoginParams, RegisterParams } from './model'
import { mockLogin, mockLogout, mockRegister } from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function login(data: LoginParams): Promise<AuthResult> {
  return USE_MOCK ? mockLogin(data) : http.post<AuthResult>('/login', data)
}

export function register(data: RegisterParams): Promise<AuthResult> {
  return USE_MOCK ? mockRegister(data) : http.post<AuthResult>('/register', data)
}

export function logout(): Promise<boolean> {
  return USE_MOCK ? mockLogout() : http.post<boolean>('/logout')
}
