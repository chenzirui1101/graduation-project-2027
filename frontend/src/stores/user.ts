import { defineStore } from 'pinia'
import { reactive } from 'vue'

const USER_KEY = 'wei-shop-user'

export interface UserState {
  isLogin: boolean
  username: string
  id: number | string
  avatar: string
  order_count?: number
  address_count?: number
}

const defaultUser: UserState = {
  isLogin: false,
  username: '',
  id: '',
  avatar: '/icon/avatar_default.png',
}

function readUser(): UserState {
  try {
    const raw = localStorage.getItem(USER_KEY)
    if (!raw) {
      return { ...defaultUser }
    }
    const parsed = JSON.parse(raw) as Partial<UserState>
    return { ...defaultUser, ...parsed }
  } catch {
    return { ...defaultUser }
  }
}

function persistUser(user: UserState) {
  try {
    localStorage.setItem(USER_KEY, JSON.stringify(user))
  } catch {
    // ignore storage errors
  }
}

export const useUserStore = defineStore('user', () => {
  const user = reactive<UserState>(readUser())

  function updateUser(patch: Partial<UserState>) {
    Object.assign(user, patch)
    persistUser(user)
    return user
  }

  function removeUser() {
    Object.assign(user, defaultUser)
    try {
      localStorage.removeItem(USER_KEY)
    } catch {
      // ignore storage errors
    }
    return user
  }

  return { user, updateUser, removeUser }
})

export default useUserStore
