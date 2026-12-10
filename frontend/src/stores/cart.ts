import { defineStore } from 'pinia'
import { computed, ref, watch } from 'vue'

const CART_KEY = 'wei-shop-cart'
const BUY_KEY = 'wei-shop-buy'

export interface CartItem {
  id: number
  count: number
  selected: boolean
  num: number
}

export interface BuyItem {
  id: number
  count: number
  num?: number
}

function readArray<T>(key: string): T[] {
  try {
    const raw = localStorage.getItem(key)
    if (!raw) {
      return []
    }
    const parsed = JSON.parse(raw)
    return Array.isArray(parsed) ? (parsed as T[]) : []
  } catch {
    return []
  }
}

function save(key: string, value: unknown) {
  try {
    localStorage.setItem(key, JSON.stringify(value))
  } catch {
    // ignore storage errors
  }
}

export const useCartStore = defineStore('cart', () => {
  const cart = ref<CartItem[]>(readArray<CartItem>(CART_KEY))
  const buy = ref<BuyItem[]>(readArray<BuyItem>(BUY_KEY))

  watch(cart, (value) => save(CART_KEY, value), { deep: true })
  watch(buy, (value) => save(BUY_KEY, value), { deep: true })

  const cartCount = computed(() => cart.value.reduce((sum, item) => sum + item.count, 0))

  const selectedItems = computed(() => cart.value.filter((item) => item.selected && item.num > 0))

  const selectedCount = computed(() =>
    selectedItems.value.reduce((sum, item) => sum + item.count, 0),
  )

  function addToCart(goods: { id: number; count?: number; num: number; selected?: boolean }) {
    const count = Math.max(1, goods.count ?? 1)
    const item = cart.value.find((row) => row.id === goods.id)

    if (item) {
      item.num = goods.num
      item.count = Math.min(item.count + count, goods.num)
      item.selected = goods.selected ?? item.selected
      return item
    }

    const newItem: CartItem = {
      id: goods.id,
      count: Math.min(count, goods.num),
      selected: goods.selected ?? true,
      num: goods.num,
    }

    cart.value.push(newItem)
    return newItem
  }

  function syncGoods(
    goodsList: Array<{ id: number; num: number }>,
    onRemove?: (id: number) => void,
  ) {
    const validIds: number[] = []

    goodsList.forEach((goods) => {
      validIds.push(goods.id)
      const item = cart.value.find((row) => row.id === goods.id)

      if (!item) {
        return
      }

      item.num = goods.num

      if (goods.num <= 0) {
        item.selected = false
        item.count = 0
      } else if (item.count > goods.num) {
        item.count = goods.num
      }
    })

    cart.value
      .filter((item) => !validIds.includes(item.id))
      .forEach((item) => {
        removeCart(item.id)
        onRemove?.(item.id)
      })
  }

  function updateCount(id: number, count: number) {
    const item = cart.value.find((row) => row.id === id)
    if (!item) {
      return
    }
    item.count = Math.min(Math.max(1, count), Math.max(item.num, 1))
  }

  function toggleSelected(id: number, selected: boolean) {
    const item = cart.value.find((row) => row.id === id)
    if (item && item.num > 0) {
      item.selected = selected
    }
  }

  function setAllSelected(selected: boolean) {
    cart.value.forEach((item) => {
      if (item.num > 0) {
        item.selected = selected
      }
    })
  }

  function removeCart(id: number) {
    cart.value = cart.value.filter((item) => item.id !== id)
  }

  function clearCart() {
    cart.value = []
  }

  function addToBuy(items?: BuyItem[]) {
    if (items && items.length > 0) {
      buy.value = items.map((item) => ({ ...item }))
      return
    }
    buy.value = selectedItems.value.map((item) => ({
      id: item.id,
      count: item.count,
      num: item.num,
    }))
  }

  function quickBuy(item: BuyItem) {
    buy.value = [{ ...item }]
  }

  function clearBuy() {
    buy.value = []
  }

  function getBuyMap() {
    const map: Record<number, BuyItem> = {}
    buy.value.forEach((item) => {
      map[item.id] = item
    })
    return map
  }

  return {
    cart,
    buy,
    cartCount,
    selectedItems,
    selectedCount,
    addToCart,
    syncGoods,
    updateCount,
    toggleSelected,
    setAllSelected,
    removeCart,
    clearCart,
    addToBuy,
    quickBuy,
    clearBuy,
    getBuyMap,
  }
})

export default useCartStore
