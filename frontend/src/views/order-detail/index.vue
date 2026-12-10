<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { EnvironmentOutlined } from '@antdv-next/icons'
import { cancelOrder, getOrderDetail, payOrder } from '@/api/order'
import type { OrderItem } from '@/api/order/model'
import { flowCurrent, orderFlowSteps } from './data'

const props = defineProps<{
  id: string
}>()

const router = useRouter()

const order = ref<OrderItem | null>(null)
const loading = ref(true)
const acting = ref(false)

const current = computed(() => (order.value ? flowCurrent(order.value) : 0))

const statusColor = computed(() => {
  if (!order.value) {
    return 'default'
  }
  if (order.value.is_cancel) {
    return 'default'
  }
  return order.value.is_pay ? 'green' : 'orange'
})

const totalQuantity = computed(
  () => order.value?.user_order_goods.reduce((sum, item) => sum + item.count, 0) ?? 0,
)

async function loadOrder() {
  loading.value = true
  try {
    order.value = await getOrderDetail(props.id)
  } catch {
    order.value = null
  } finally {
    loading.value = false
  }
}

async function onCancel() {
  if (!order.value) {
    return
  }
  acting.value = true
  try {
    const result = await cancelOrder(order.value.id)
    if (result) {
      message.success('取消成功')
      await loadOrder()
    }
  } finally {
    acting.value = false
  }
}

async function onPay() {
  if (!order.value) {
    return
  }
  acting.value = true
  try {
    const result = await payOrder(order.value.id)
    if (result) {
      message.success('支付成功')
      await loadOrder()
    }
  } finally {
    acting.value = false
  }
}

onMounted(loadOrder)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>
        <router-link to="/order/list">我的订单</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>订单详情</a-breadcrumb-item>
    </a-breadcrumb>

    <div v-if="loading" class="rounded-xl bg-white p-8">
      <a-skeleton active :paragraph="{ rows: 10 }" />
    </div>

    <a-result
      v-else-if="!order"
      status="404"
      title="订单不存在"
      sub-title="该订单可能已被删除或无权查看"
    >
      <template #extra>
        <router-link to="/order/list">
          <a-button type="primary">返回订单列表</a-button>
        </router-link>
      </template>
    </a-result>

    <template v-else>
      <section class="rounded-xl bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
          <div>
            <div class="flex items-center gap-3">
              <h1 class="text-xl font-bold text-gray-800">订单详情</h1>
              <a-tag :color="statusColor">{{ order.status_text }}</a-tag>
            </div>
            <p class="mt-2 text-xs text-gray-400">
              订单号：{{ order.order_no }} · 下单时间：{{ order.created_at }}
            </p>
          </div>
          <div class="flex gap-2">
            <router-link to="/order/list">
              <a-button>返回列表</a-button>
            </router-link>
            <template v-if="!order.is_pay && !order.is_cancel">
              <a-popconfirm
                title="确定取消该订单吗？"
                ok-text="取消订单"
                cancel-text="再想想"
                @confirm="onCancel"
              >
                <a-button :loading="acting">取消订单</a-button>
              </a-popconfirm>
              <a-popconfirm
                title="确认支付该订单吗？"
                ok-text="确认支付"
                cancel-text="取消"
                @confirm="onPay"
              >
                <a-button type="primary" :loading="acting">去支付</a-button>
              </a-popconfirm>
            </template>
          </div>
        </div>

        <a-alert
          v-if="order.is_cancel"
          class="mt-5"
          type="warning"
          show-icon
          message="该订单已取消"
          description="订单取消后商品库存已恢复，如有需要可以重新下单。"
        />
        <div v-else class="mt-6 rounded-xl bg-gray-50/60 px-4 py-4">
          <a-steps :current="current" size="small" :items="orderFlowSteps" />
        </div>
      </section>

      <section class="mt-4 rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-3 flex items-center gap-2 text-base font-semibold text-gray-800">
          <EnvironmentOutlined class="text-[#ff6a00]" />
          收货信息
        </h2>
        <div class="rounded-xl border border-gray-100 bg-gray-50/50 p-4 text-sm">
          <p class="font-semibold text-gray-800">
            {{ order.address_name }}
            <span class="ml-3 font-normal text-gray-500">{{ order.address_tel }}</span>
          </p>
          <p class="mt-1 text-gray-500">{{ order.address_area }} {{ order.address_detail }}</p>
        </div>
      </section>

      <section class="mt-4 rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-base font-semibold text-gray-800">商品清单</h2>

        <div
          v-for="item in order.user_order_goods"
          :key="item.id"
          class="flex items-center gap-4 border-b border-gray-100 py-4 last:border-b-0"
        >
          <router-link
            v-if="item.goods_goods.id"
            :to="{ name: 'goodsinfo', params: { id: item.goods_goods.id } }"
            class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-100"
          >
            <img
              :src="item.goods_goods.image"
              :alt="item.goods_goods.name"
              class="h-full w-full object-cover"
            />
          </router-link>
          <div v-else class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-100">
            <img :src="item.goods_goods.image" :alt="item.goods_goods.name" class="h-full w-full object-cover" />
          </div>

          <div class="min-w-0 flex-1">
            <p class="ellipsis-2 text-sm text-gray-700">{{ item.goods_goods.name }}</p>
            <p class="mt-1 text-xs text-gray-400">单价 ¥{{ Number(item.price).toFixed(2) }}</p>
          </div>

          <div class="w-20 text-center text-sm text-gray-500">x{{ item.count }}</div>
          <div class="w-24 text-right text-base font-semibold text-[#f5222d]">
            ¥{{ (Number(item.price) * item.count).toFixed(2) }}
          </div>
        </div>

        <div v-if="order.note" class="mt-4 rounded-xl bg-orange-50/60 p-4 text-sm">
          <span class="text-gray-400">订单备注：</span>
          <span class="text-gray-600">{{ order.note }}</span>
        </div>

        <div class="mt-4 ml-auto w-72 space-y-2 border-t border-gray-100 pt-4 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-400">商品金额</span>
            <span class="text-gray-700">¥{{ Number(order.price).toFixed(2) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">运费</span>
            <span class="text-gray-700">¥0.00</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">商品数量</span>
            <span class="text-gray-700">{{ totalQuantity }} 件</span>
          </div>
          <div class="flex items-end justify-between border-t border-gray-100 pt-2">
            <span class="text-gray-500">实付金额</span>
            <span class="price text-2xl">¥{{ Number(order.price).toFixed(2) }}</span>
          </div>
        </div>
      </section>
    </template>
  </div>
</template>
