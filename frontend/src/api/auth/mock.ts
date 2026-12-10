import type { AuthResult, LoginParams, RegisterParams } from './model'

const MOCK_TOKEN = 'mock-session-id-2027'
const MOCK_AVATAR = '/icon/avatar_default.png'

function delay<T>(data: T, ms = 300): Promise<T> {
  return new Promise((resolve) => {
    setTimeout(() => resolve(data), ms)
  })
}

export function mockLogin(params: LoginParams): Promise<AuthResult> {
  return delay({
    id: 1,
    session_id: MOCK_TOKEN,
    username: params.username,
    avatar: MOCK_AVATAR,
  })
}

export function mockRegister(params: RegisterParams): Promise<AuthResult> {
  return delay({
    id: 2,
    session_id: MOCK_TOKEN,
    username: params.username,
    avatar: MOCK_AVATAR,
  })
}

export function mockLogout(): Promise<boolean> {
  return delay(true)
}
