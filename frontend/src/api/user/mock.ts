import type { UserInfo } from './model'

export function mockGetUser(): Promise<UserInfo> {
  return new Promise((resolve) => {
    setTimeout(() => {
      resolve({
        id: 1,
        username: 'demo',
        avatar: '/icon/avatar_default.png',
        order_count: 3,
        address_count: 2,
      })
    }, 300)
  })
}
