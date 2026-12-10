<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { DeleteOutlined } from '@antdv-next/icons'
import { getCartList } from '@/api/cart'
import type { CartGoods } from '@/api/cart/model'
import { useCartStore } from '@/stores/cart'
import { cartEmptyImage, cartTips } from './data'

const router = useRouter()
const cartStore = useCartStore()

const goodsList = ref<CartGoods[]>([])
const loading = ref(true)
const initialized = ref(false)

interface CartRow extends CartGoods {
  count: number
  selected: boolean
}

const rows = computed<CartRow[]>(() => {
  return goodsList.value
    .map((goods) => {
      const item = cartStore.cart.find((row) => row.id === goods.id)
      if (!item) {
        return null
      }
      return {
        ...goods,
        count: item.count,
        selected: item.selected,
      }
    })
    .filter((row): row is CartRow => row !== null)
})

const availableRows = computed(() => rows.value.filter((row) => row.num > 0))

const allChecked = computed({
  get: () =>
    availableRows.value.length > 0 && availableRows.value.every((row) => row.selected),
  set: (value: boolean) => cartStore.setAllSelected(value),
})

const indeterminate = computed(
  () =>
    availableRows.value.some((row) => row.selected) &&
    !availableRows.value.every((row) => row.selected),
)

const total = computed(() =>
  rows.value.reduce((sum, row) => {
    return row.selected && row.num > 0 ? sum + Number(row.price) * row.count : sum
  }, 0),
)

const selectedCount = computed(() => cartStore.selectedCount)

async function loadCart() {
  const ids = cartStore.cart.map((item) => item.id)

  if (ids.length === 0) {
    loading.value = false
    initialized.value = true
    return
  }

  loading.value = true
  try {
    const data = await getCartList(ids)
    goodsList.value = data
    cartStore.syncGoods(
      data.map((item) => ({ id: item.id, num: item.num })),
      (removedId) => {
        goodsList.value = goodsList.value.filter((item) => item.id !== removedId)
      },
    )
  } catch {
    goodsList.value = []
  } finally {
    loading.value = false
    initialized.value = true
  }
}

function onCountChange(id: number, value: number | null) {
  if (typeof value === 'number') {
    cartStore.updateCount(id, value)
  }
}

function onSelect(id: number, checked: boolean) {
  cartStore.toggleSelected(id, checked)
}

function removeItem(id: number) {
  cartStore.removeCart(id)
  goodsList.value = goodsList.value.filter((item) => item.id !== id)
  message.success('已删除该商品')
}

function goShopping() {
  router.push({ name: 'category' })
}

function checkout() {
  if (selectedCount.value === 0) {
    message.warning('请先选择要结算的商品')
    return
  }

  cartStore.addToBuy()
  router.push({ name: 'order_create' })
}

onMounted(loadCart)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>购物车</a-breadcrumb-item>
    </a-breadcrumb>

    <section class="rounded-xl bg-white p-6 shadow-sm">
      <div class="mb-4 flex items-end justify-between border-b border-gray-100 pb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">我的购物车</h1>
          <p class="mt-1 text-xs text-gray-400">共 {{ rows.length }} 种商品</p>
        </div>
        <div class="flex gap-4 text-xs text-gray-400">
          <span v-for="tip in cartTips" :key="tip">· {{ tip }}</span>
        </div>
      </div>

      <div v-if="loading" class="py-6">
        <a-skeleton active :paragraph="{ rows: 8 }" />
      </div>

      <div v-else-if="rows.length === 0" class="py-10">
        <a-empty :image="cartEmptyImage" description="购物车目前还没有商品">
          <a-button type="primary" size="large" @click="goShopping">去购物</a-button>
        </a-empty>
      </div>

      <template v-else>
        <div
          class="grid grid-cols-[40px_minmax(0,1fr)_120px_150px_120px_80px] items-center gap-4 border-b border-gray-100 bg-gray-50/70 px-4 py-3 text-xs text-gray-400"
        >
          <a-checkbox v-model:checked="allChecked" :indeterminate="indeterminate" />
          <span>商品信息</span>
          <span class="text-center">单价</span>
          <span class="text-center">数量</span>
          <span class="text-center">小计</span>
          <span class="text-center">操作</span>
        </div>

        <div
          v-for="row in rows"
          :key="row.id"
          class="grid grid-cols-[40px_minmax(0,1fr)_120px_150px_120px_80px] items-center gap-4 border-b border-gray-100 px-4 py-4"
          :class="{ 'opacity-60': row.num <= 0 }"
        >
          <a-checkbox
            :checked="row.selected"
            :disabled="row.num <= 0"
            @change="onSelect(row.id, ($event.target as HTMLInputElement).checked)"
          />

          <div class="flex min-w-0 items-center gap-4">
            <router-link
              :to="{ name: 'goodsinfo', params: { id: row.id } }"
              class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-gray-50"
            >
              <img :src="row.image" :alt="row.name" class="h-full w-full object-cover" />
            </router-link>
            <div class="min-w-0">
              <router-link
                :to="{ name: 'goodsinfo', params: { id: row.id } }"
                class="ellipsis-2 text-sm leading-5 text-gray-700 hover:text-[#ff6a00]"
              >
                {{ row.name }}
              </router-link>
              <p class="mt-1 text-xs" :class="row.num > 0 ? 'text-green-600' : 'text-red-500'">
                {{ row.num > 0 ? `有货（库存 ${row.num} 件）` : '暂时缺货' }}
              </p>
            </div>
          </div>

          <div class="text-center text-sm text-gray-600">¥{{ Number(row.price).toFixed(2) }}</div>

          <div class="flex justify-center">
            <a-input-number
              :value="row.count"
              :min="row.num > 0 ? 1 : 0"
              :max="Math.max(row.num, 1)"
              :disabled="row.num <= 0"
              size="small"
              @change="(value: number | null) => onCountChange(row.id, value)"
            />
          </div>

          <div class="text-center text-base font-semibold text-[#f5222d]">
            ¥{{ (Number(row.price) * row.count).toFixed(2) }}
          </div>

          <div class="text-center">
            <a-popconfirm title="确定删除该商品吗？" ok-text="删除" cancel-text="取消" @confirm="removeItem(row.id)">
              <a-button type="text" danger size="small">
                <template #icon>
                  <DeleteOutlined />
                </template>
                删除
              </a-button>
            </a-popconfirm>
          </div>
        </div>

        <div class="mt-5 flex items-center justify-between rounded-xl bg-gray-50/70 px-5 py-4">
          <a-checkbox v-model:checked="allChecked" :indeterminate="indeterminate">
            全选
          </a-checkbox>

          <div class="flex items-center gap-6">
            <span class="text-sm text-gray-500">
              已选 <span class="font-semibold text-[#ff6a00]">{{ selectedCount }}</span> 件
            </span>
            <div class="text-sm text-gray-500">
              合计：
              <span class="price text-2xl">¥{{ total.toFixed(2) }}</span>
            </div>
            <a-button type="primary" size="large" class="min-w-[140px]" @click="checkout">
              去结算
            </a-button>
          </div>
        </div>
      </template>
    </section>
  </div>
</template>
