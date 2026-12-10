<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { EnvironmentOutlined, PlusOutlined } from '@antdv-next/icons'
import { deleteAddress, getAddressList } from '@/api/address'
import type { AddressItem } from '@/api/address/model'
import { addressEmptyImage, addressTips } from './data'

const route = useRoute()
const router = useRouter()

const addresses = ref<AddressItem[]>([])
const loading = ref(true)

const selectMode = computed(() => route.query.select === '1')

async function loadAddressList() {
  loading.value = true
  try {
    addresses.value = await getAddressList()
  } catch {
    addresses.value = []
  } finally {
    loading.value = false
  }
}

function goAdd() {
  router.push({
    name: 'address_add',
    query: selectMode.value ? { select: '1' } : {},
  })
}

function goEdit(item: AddressItem) {
  router.push({
    name: 'address_edit',
    params: { id: item.id },
    query: selectMode.value ? { select: '1' } : {},
  })
}

async function onDelete(item: AddressItem) {
  const result = await deleteAddress(item.id)
  if (result) {
    message.success('删除成功')
    await loadAddressList()
  }
}

function onSelect(item: AddressItem) {
  if (!selectMode.value) {
    return
  }
  router.replace({ name: 'order_create', query: { id: item.id } })
}

onMounted(loadAddressList)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>
        <router-link to="/user">个人中心</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>{{ selectMode ? '选择收货地址' : '收货地址' }}</a-breadcrumb-item>
    </a-breadcrumb>

    <section class="rounded-xl bg-white p-6 shadow-sm">
      <div class="mb-5 flex items-end justify-between border-b border-gray-100 pb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">
            {{ selectMode ? '选择收货地址' : '我的收货地址' }}
          </h1>
          <p class="mt-1 text-xs text-gray-400">
            {{ selectMode ? '点击地址卡片即可用于当前订单' : `共 ${addresses.length} 个收货地址` }}
          </p>
        </div>
        <a-button type="primary" @click="goAdd">
          <template #icon>
            <PlusOutlined />
          </template>
          新增地址
        </a-button>
      </div>

      <a-alert
        v-if="selectMode"
        class="mb-4"
        type="info"
        show-icon
        message="正在为订单选择收货地址"
        description="点击任意地址卡片返回确认订单页面；如需新增地址，请点击右上角按钮。"
      />

      <div v-if="loading" class="py-6">
        <a-skeleton active :paragraph="{ rows: 8 }" />
      </div>

      <div v-else-if="addresses.length === 0" class="py-10">
        <a-empty :image="addressEmptyImage" description="还没有收货地址，快去添加一个吧">
          <a-button type="primary" size="large" @click="goAdd">新增收货地址</a-button>
        </a-empty>
      </div>

      <div v-else class="grid grid-cols-2 gap-4">
        <article
          v-for="item in addresses"
          :key="item.id"
          class="group relative rounded-xl border p-5 transition"
          :class="
            selectMode
              ? 'cursor-pointer border-gray-200 hover:border-[#ff6a00] hover:shadow-md'
              : 'border-gray-200 hover:shadow-md'
          "
          @click="onSelect(item)"
        >
          <div class="flex items-start justify-between">
            <div class="flex items-center gap-2">
              <span class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-50 text-[#ff6a00]">
                <EnvironmentOutlined />
              </span>
              <div>
                <p class="text-sm font-semibold text-gray-800">
                  {{ item.name }}
                  <span class="ml-2 font-normal text-gray-500">{{ item.tel }}</span>
                </p>
                <p class="mt-0.5 text-xs text-gray-400">{{ item.area }}</p>
              </div>
            </div>
            <a-tag v-if="item.is_default" color="orange">默认</a-tag>
          </div>

          <p class="mt-3 min-h-[40px] text-sm leading-5 text-gray-600">
            {{ item.full_address || `${item.area} ${item.detail}` }}
          </p>

          <div class="mt-3 flex items-center justify-end gap-2 border-t border-gray-100 pt-3">
            <a-button type="link" size="small" @click.stop="goEdit(item)">编辑</a-button>
            <a-popconfirm
              title="确定删除该地址吗？"
              ok-text="删除"
              cancel-text="取消"
              @confirm="onDelete(item)"
            >
              <a-button type="link" size="small" danger @click.stop>删除</a-button>
            </a-popconfirm>
            <span v-if="selectMode" class="text-xs text-[#ff6a00]">点击选择</span>
          </div>
        </article>
      </div>

      <ul class="mt-6 space-y-1 text-xs text-gray-400">
        <li v-for="tip in addressTips" :key="tip">· {{ tip }}</li>
      </ul>
    </section>
  </div>
</template>
