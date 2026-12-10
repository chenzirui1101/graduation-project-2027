<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { RightOutlined } from '@antdv-next/icons'
import { cancelOrder, getOrderList, payOrder } from '@/api/order'
import type { OrderItem } from '@/api/order/model'
import { orderEmptyImage, statusColor, statusText } from './data'

const router = useRouter()

const orders = ref<OrderItem[]>([])
const loading = ref(true)
const acting = ref<number | null>(null)

async function loadOrders() {
  loading.value = true
  try {
    orders.value = await getOrderList()
  } catch {
    orders.value = []
  } finally {
    loading.value = false
  }
}

async function onCancel(order: OrderItem) {
  acting.value = order.id
  try {
    const result = await cancelOrder(order.id)
    if (result) {
      message.success('取消成功')
      await loadOrders()
    }
  } finally {
    acting.value = null
  }
}

async function onPay(order: OrderItem) {
  acting.value = order.id
  try {
    const result = await payOrder(order.id)
    if (result) {
      message.success('支付成功')
      await loadOrders()
    }
  } finally {
    acting.value = null
  }
}

function showDetail(id: number) {
  router.push({ name: 'order_show', params: { id } })
}

function goShopping() {
  router.push({ name: 'goodslist' })
}

onMounted(loadOrders)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>我的订单</a-breadcrumb-item>
    </a-breadcrumb>

    <section class="rounded-xl bg-white p-6 shadow-sm">
      <div class="mb-5 flex items-end justify-between border-b border-gray-100 pb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">我的订单</h1>
          <p class="mt-1 text-xs text-gray-400">共 {{ orders.length }} 笔订单</p>
        </div>
        <router-link to="/user" class="text-sm text-gray-400 hover:text-[#ff6a00]">
          返回个人中心
        </router-link>
      </div>

      <div v-if="loading" class="py-6">
        <a-skeleton active :paragraph="{ rows: 8 }" />
      </div>

      <div v-else-if="orders.length === 0" class="py-10">
        <a-empty :image="orderEmptyImage" description="暂无订单，快去挑选心仪的商品吧">
          <a-button type="primary" size="large" @click="goShopping">去购物</a-button>
        </a-empty>
      </div>

      <div v-else class="space-y-4">
        <article
          v-for="order in orders"
          :key="order.id"
          class="overflow-hidden rounded-xl border border-gray-100 transition hover:shadow-sm"
        >
          <div
            class="flex items-center justify-between border-b border-gray-100 bg-gray-50/60 px-5 py-3 text-xs text-gray-500"
          >
            <div class="flex items-center gap-4">
              <span>订单号：{{ order.order_no }}</span>
              <span>{{ order.created_at }}</span>
            </div>
            <a-tag :color="statusColor(order)">{{ statusText(order) }}</a-tag>
          </div>

          <div
            class="flex cursor-pointer items-center gap-4 px-5 py-4"
            @click="showDetail(order.id)"
          >
            <div class="flex flex-1 gap-3 overflow-hidden">
              <div
                v-for="item in order.user_order_goods.slice(0, 5)"
                :key="item.id"
                class="relative h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-gray-50"
              >
                <img
                  :src="item.goods_goods.image"
                  :alt="item.goods_goods.name"
                  class="h-full w-full object-cover"
                />
                <span
                  class="absolute bottom-0 right-0 rounded-tl bg-black/60 px-1.5 text-xs text-white"
                >
                  x{{ item.count }}
                </span>
              </div>
              <div
                v-if="order.user_order_goods.length > 5"
                class="flex h-20 w-20 items-center justify-center rounded-lg bg-gray-50 text-sm text-gray-400"
              >
                +{{ order.user_order_goods.length - 5 }}
              </div>
            </div>

            <div class="w-40 shrink-0 text-right">
              <p class="text-xs text-gray-400">{{ order.is_pay ? '实付金额' : '应付金额' }}</p>
              <p class="price mt-1 text-xl">¥{{ Number(order.price).toFixed(2) }}</p>
            </div>
          </div>

          <div
            class="flex items-center justify-between border-t border-gray-100 px-5 py-3 text-sm"
          >
            <span class="text-xs text-gray-400">
              共 {{ order.user_order_goods.reduce((sum, item) => sum + item.count, 0) }} 件商品
            </span>
            <div class="flex gap-2">
              <a-popconfirm
                v-if="!order.is_pay && !order.is_cancel"
                title="确定取消该订单吗？"
                ok-text="取消订单"
                cancel-text="再想想"
                @confirm="onCancel(order)"
              >
                <a-button size="small" :loading="acting === order.id">取消订单</a-button>
              </a-popconfirm>

              <a-popconfirm
                v-if="!order.is_pay && !order.is_cancel"
                title="确认支付该订单吗？"
                ok-text="确认支付"
                cancel-text="取消"
                @confirm="onPay(order)"
              >
                <a-button type="primary" size="small" :loading="acting === order.id">
                  去支付
                </a-button>
              </a-popconfirm>

              <a-button size="small" @click="showDetail(order.id)">
                查看详情
                <RightOutlined class="text-xs" />
              </a-button>
            </div>
          </div>
        </article>
      </div>
    </section>
  </div>
</template>
