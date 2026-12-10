import axios, { type AxiosRequestConfig } from 'axios'
import { message } from 'antdv-next'
import { useTokenStore } from '@/stores/token'
import { useUserStore } from '@/stores/user'

export interface ApiEnvelope<T = unknown> {
  code: number
  data: T
  msg: string
  errors: string[]
}

export class ApiError extends Error {
  code: number

  constructor(messageText: string, code = 0) {
    super(messageText)
    this.name = 'ApiError'
    this.code = code
  }
}

const service = axios.create({
  baseURL: '/api',
  timeout: 15000,
  withCredentials: true,
})

service.interceptors.request.use((config) => {
  const tokenStore = useTokenStore()
  if (tokenStore.token) {
    config.headers.set('user', tokenStore.token)
  }
  return config
})

service.interceptors.response.use(
  (response): any => {
    const payload = response.data as ApiEnvelope

    // 非统一格式（例如文件流）直接返回
    if (!payload || typeof payload.code !== 'number') {
      return payload
    }

    if (payload.code === 1) {
      return payload.data
    }

    if (payload.code === 0) {
      const tokenStore = useTokenStore()
      const userStore = useUserStore()
      tokenStore.removeToken()
      userStore.removeUser()

      message.warning(payload.msg || '请先登录')

      const current = window.location.pathname + window.location.search
      if (!window.location.pathname.startsWith('/login')) {
        window.location.href = `/login?redirect=${encodeURIComponent(current)}`
      }

      return Promise.reject(new ApiError(payload.msg || '未登录', 0))
    }

    const text = payload.errors?.[0] || payload.msg || '请求失败'
    message.error(text)

    return Promise.reject(new ApiError(text, payload.code))
  },
  (error) => {
    const text =
      error?.response?.status === 404
        ? '接口不存在'
        : error?.response?.status >= 500
          ? '服务器开小差了，请稍后再试'
          : error?.code === 'ECONNABORTED'
            ? '请求超时，请稍后再试'
            : '网络异常，请检查后端服务是否启动'

    message.error(text)

    return Promise.reject(new ApiError(text, -1))
  },
)

export const http = {
  get<T>(url: string, config?: AxiosRequestConfig): Promise<T> {
    return service.get(url, config) as unknown as Promise<T>
  },
  post<T>(url: string, data?: unknown, config?: AxiosRequestConfig): Promise<T> {
    return service.post(url, data, config) as unknown as Promise<T>
  },
}

export default service
