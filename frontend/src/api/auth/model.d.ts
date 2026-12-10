export interface LoginParams {
  username: string
  password: string
}

export interface RegisterParams {
  username: string
  password: string
  confirmPassword?: string
}

export interface AuthResult {
  id: number
  session_id: string
  username: string
  avatar?: string
}
