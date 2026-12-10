<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { EnvironmentOutlined, RightOutlined } from '@antdv-next/icons'
import { getCartList } from '@/api/cart'
import type { CartGoods } from '@/api/cart/model'
import { getDefaultAddress } from '@/api/address'
import type { AddressItem } from '@/api/address/model'
import { createOrder } from '@/api/order'
import { useCartStore } from '@/stores/cart'
import { deliveryInfo, maxNoteLength } from './data'

const route = useRoute()
const router = useRouter()
const cartStore = useCartStore()

interface OrderRow extends CartGoods {
  count: number
}

const rows = ref<OrderRow[]>([])
const address = ref<AddressItem | null>(null)
const note = ref('')
const loading = ref(true)
const submitting = ref(false)

const total = computed(() =>
  rows.value.reduce((sum, row) => sum + Number(row.price) * row.count, 0),
)

const quantity = computed(() => rows.value.reduce((sum, row) => sum + row.count, 0))

function goSelectAddress() {
  router.push({ name: 'address', query: { select: '1' } })
}

async function loadAddress() {
  if (cartStore.buy.length === 0) {
    return
  }

  try {
    const data = await getDefaultAddress(route.query.id ? String(route.query.id) : undefined)
    address.value = data === true ? null : data
  } catch {
    address.value = null
  }
}

async function loadGoods() {
  const buy = cartStore.buy

  if (buy.length === 0) {
    message.warning('请先从购物车或商品详情选择要购买的商品')
    router.replace({ name: 'cart' })
    return
  }

  loading.value = true
  try {
    const ids = buy.map((item) => item.id)
    const data = await getCartList(ids)
    const buyMap = cartStore.getBuyMap()

    rows.value = data.map((goods) => ({
      ...goods,
      count: buyMap[goods.id]?.count ?? 1,
    }))

    if (rows.value.length === 0) {
      message.warning('商品已下架，请重新选择')
      router.replace({ name: 'cart' })
    }
  } catch {
    rows.value = []
  } finally {
    loading.value = false
  }
}

async function submitOrder() {
  if (!address.value) {
    message.warning('请先添加收货地址')
    goSelectAddress()
    return
  }

  if (rows.value.length === 0) {
    message.warning('没有可购买的商品')
    return
  }

  submitting.value = true
  try {
    const buyIds = rows.value.map((row) => row.id)
    const orderId = await createOrder({
      address: address.value.id,
      goods: rows.value.map((row) => ({ id: row.id, count: row.count })),
      note: note.value,
    })

    if (orderId) {
      // 已下单的商品从购物车移除
      cartStore.cart
        .filter((item) => item.selected && buyIds.includes(item.id))
        .forEach((item) => cartStore.removeCart(item.id))

      cartStore.clearBuy()
      message.success('下单成功')
      router.push({ name: 'order_list' })
    }
  } finally {
    submitting.value = false
  }
}

watch(
  () => route.query.id,
  () => loadAddress(),
)

onMounted(() => {
  loadGoods()
  loadAddress()
})
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>
        <router-link to="/cart">购物车</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>确认订单</a-breadcrumb-item>
    </a-breadcrumb>

    <h1 class="mb-4 text-2xl font-bold text-gray-800">确认订单</h1>

    <div v-if="loading" class="rounded-xl bg-white p-8">
      <a-skeleton active :paragraph="{ rows: 10 }" />
    </div>

    <div v-else class="grid grid-cols-[minmax(0,1fr)_360px] items-start gap-4">
      <div class="space-y-4">
        <section class="rounded-xl bg-white p-5 shadow-sm">
          <div class="mb-3 flex items-center justify-between">
            <h2 class="flex items-center gap-2 text-base font-semibold text-gray-800">
              <EnvironmentOutlined class="text-[#ff6a00]" />
              收货地址
            </h2>
            <a class="text-sm text-[#ff6a00]" @click="goSelectAddress">
              {{ address ? '更换地址' : '添加地址' }}
            </a>
          </div>

          <button
            v-if="address"
            type="button"
            class="flex w-full items-center justify-between rounded-xl border border-orange-100 bg-orange-50/50 p-4 text-left transition hover:border-[#ff6a00]"
            @click="goSelectAddress"
          >
            <div>
              <p class="text-sm font-semibold text-gray-800">
                {{ address.name }}
                <span class="ml-3 font-normal text-gray-500">{{ address.tel }}</span>
              </p>
              <p class="mt-1 text-sm text-gray-500">
                {{ address.area }} {{ address.detail }}
              </p>
            </div>
            <RightOutlined class="text-gray-300" />
          </button>

          <button
            v-else
            type="button"
            class="flex w-full items-center justify-center gap-2 rounded-xl border border-dashed border-gray-300 p-6 text-sm text-gray-400 transition hover:border-[#ff6a00] hover:text-[#ff6a00]"
            @click="goSelectAddress"
          >
            <EnvironmentOutlined />
            请先添加收货地址
          </button>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm">
          <h2 class="mb-4 text-base font-semibold text-gray-800">商品清单</h2>

          <div
            v-for="row in rows"
            :key="row.id"
            class="flex items-center gap-4 border-b border-gray-100 py-4 last:border-b-0"
          >
            <router-link
              :to="{ name: 'goodsinfo', params: { id: row.id } }"
              class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-100"
            >
              <img :src="row.image" :alt="row.name" class="h-full w-full object-cover" />
            </router-link>
            <div class="min-w-0 flex-1">
              <router-link
                :to="{ name: 'goodsinfo', params: { id: row.id } }"
                class="ellipsis-2 text-sm text-gray-700 hover:text-[#ff6a00]"
              >
                {{ row.name }}
              </router-link>
              <p class="mt-1 text-xs text-gray-400">库存 {{ row.num }} 件</p>
            </div>
            <div class="text-sm text-gray-500">¥{{ Number(row.price).toFixed(2) }}</div>
            <div class="w-16 text-center text-sm text-gray-500">x{{ row.count }}</div>
            <div class="w-24 text-right text-base font-semibold text-[#f5222d]">
              ¥{{ (Number(row.price) * row.count).toFixed(2) }}
            </div>
          </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm">
          <h2 class="mb-3 text-base font-semibold text-gray-800">订单备注</h2>
          <a-textarea
            v-model:value="note"
            :maxlength="maxNoteLength"
            :rows="3"
            show-count
            placeholder="选填，给商家留言（例如：请尽快发货）"
          />
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm">
          <h2 class="mb-3 text-base font-semibold text-gray-800">配送信息</h2>
          <div
            v-for="item in deliveryInfo"
            :key="item.label"
            class="flex justify-between border-b border-gray-50 py-2 text-sm last:border-b-0"
          >
            <span class="text-gray-400">{{ item.label }}</span>
            <span class="text-gray-600">{{ item.value }}</span>
          </div>
        </section>
      </div>

      <aside class="sticky top-[190px] rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-base font-semibold text-gray-800">订单金额</h2>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-400">商品金额</span>
            <span class="text-gray-700">¥{{ total.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">运费</span>
            <span class="text-gray-700">¥0.00</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">商品数量</span>
            <span class="text-gray-700">{{ quantity }} 件</span>
          </div>
          <a-divider class="my-2" />
          <div class="flex items-end justify-between">
            <span class="text-gray-500">应付总额</span>
            <span class="price text-2xl">¥{{ total.toFixed(2) }}</span>
          </div>
        </div>

        <a-button
          type="primary"
          size="large"
          block
          class="mt-5"
          :loading="submitting"
          @click="submitOrder"
        >
          提交订单
        </a-button>
        <p class="mt-3 text-center text-xs text-gray-400">
          提交订单即表示同意《微商城交易服务协议》
        </p>
      </aside>
    </div>
  </div>
</template>
