import type { AddressItem, AddressPayload } from './model'

let addresses: AddressItem[] = [
  {
    id: 1,
    name: '张三',
    tel: '13888888888',
    area: '北京市-北京市-东城区',
    detail: '东长安街 100 号',
    is_default: true,
    full_address: '北京市-北京市-东城区 东长安街 100 号',
  },
  {
    id: 2,
    name: '李四',
    tel: '13999999999',
    area: '广东省-深圳市-南山区',
    detail: '科技园南区 8 栋 501',
    is_default: false,
    full_address: '广东省-深圳市-南山区 科技园南区 8 栋 501',
  },
]

function delay<T>(data: T, ms = 250): Promise<T> {
  return new Promise((resolve) => {
    setTimeout(() => resolve(data), ms)
  })
}

export function mockGetAddressList(): Promise<AddressItem[]> {
  return delay([...addresses])
}

export function mockGetAddressDetail(id: number): Promise<AddressItem | null> {
  return delay(addresses.find((item) => item.id === Number(id)) ?? null)
}

export function mockSaveAddress(data: AddressPayload): Promise<number> {
  if (data.id) {
    const index = addresses.findIndex((item) => item.id === Number(data.id))
    if (index >= 0) {
      addresses[index] = {
        ...addresses[index],
        ...data,
        id: Number(data.id),
        full_address: `${data.area} ${data.detail}`,
      }
      return delay(Number(data.id))
    }
  }

  const id = Math.max(0, ...addresses.map((item) => item.id)) + 1
  addresses.push({
    ...data,
    id,
    full_address: `${data.area} ${data.detail}`,
  })

  return delay(id)
}

export function mockDeleteAddress(id: number): Promise<boolean> {
  addresses = addresses.filter((item) => item.id !== Number(id))
  return delay(true)
}

export function mockGetDefaultAddress(id?: number): Promise<AddressItem | true> {
  if (id) {
    const current = addresses.find((item) => item.id === Number(id))
    if (current) {
      return delay(current)
    }
  }

  const address = addresses.find((item) => item.is_default) ?? addresses[0]
  return delay(address ?? true)
}
