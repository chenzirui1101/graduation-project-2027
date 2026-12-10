export interface AddressItem {
  id: number
  name: string
  tel: string
  area: string
  detail: string
  is_default?: boolean
  full_address?: string
}

export interface AddressPayload {
  id?: number
  name: string
  tel: string
  area: string
  detail: string
  is_default?: boolean
}
