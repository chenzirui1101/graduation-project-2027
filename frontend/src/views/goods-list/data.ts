export type SortType = 'default' | 'priceAsc' | 'priceDesc'

export const sortOptions: Array<{ value: SortType; label: string }> = [
  { value: 'default', label: '综合' },
  { value: 'priceAsc', label: '价格从低到高' },
  { value: 'priceDesc', label: '价格从高到低' },
]

export const PAGE_SIZE = 10
