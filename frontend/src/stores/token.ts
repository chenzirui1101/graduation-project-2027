import { defineStore } from 'pinia'
import { ref } from 'vue'

const TOKEN_KEY = 'wei-shop-token'

function readToken(): string {
  try {
    return localStorage.getItem(TOKEN_KEY) || ''
  } catch {
    return ''
  }
}

export const useTokenStore = defineStore('token', () => {
  const token = ref<string>(readToken())

  function updateToken(value: string) {
    token.value = value
    try {
      localStorage.setItem(TOKEN_KEY, value)
    } catch {
      // ignore storage errors
    }
  }

  function removeToken() {
    token.value = ''
    try {
      localStorage.removeItem(TOKEN_KEY)
    } catch {
      // ignore storage errors
    }
  }

  return { token, updateToken, removeToken }
})

export default useTokenStore
