import { http } from '../request'
import type { AddressItem, AddressPayload } from './model'
import {
  mockDeleteAddress,
  mockGetAddressDetail,
  mockGetAddressList,
  mockGetDefaultAddress,
  mockSaveAddress,
} from './mock'

// Mock 开关：true 使用 mock 数据，false 请求 Laravel 后端
const USE_MOCK = false

export function getAddressList(): Promise<AddressItem[]> {
  return USE_MOCK ? mockGetAddressList() : http.get<AddressItem[]>('/address')
}

export function getAddressDetail(id: number | string): Promise<AddressItem | null> {
  return USE_MOCK
    ? mockGetAddressDetail(Number(id))
    : http.get<AddressItem | null>('/address/edit', { params: { id } })
}

export function saveAddress(data: AddressPayload): Promise<number> {
  return USE_MOCK ? mockSaveAddress(data) : http.post<number>('/address/save', data)
}

export function deleteAddress(id: number | string): Promise<boolean> {
  return USE_MOCK
    ? mockDeleteAddress(Number(id))
    : http.post<boolean>('/address/del', { id })
}

export function getDefaultAddress(id?: number | string): Promise<AddressItem | true> {
  return USE_MOCK
    ? mockGetDefaultAddress(id ? Number(id) : undefined)
    : http.get<AddressItem | true>('/address/def', { params: id ? { id } : {} })
}
