<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'antdv-next'
import {
  EnvironmentOutlined,
  LogoutOutlined,
  MessageOutlined,
  ProfileOutlined,
  RightOutlined,
  ShoppingCartOutlined,
} from '@antdv-next/icons'
import { logout } from '@/api/auth'
import { getUser } from '@/api/user'
import { useTokenStore } from '@/stores/token'
import { useUserStore } from '@/stores/user'
import { useCartStore } from '@/stores/cart'
import { userBackground, userQuickLinks, userServiceItems } from './data'

const router = useRouter()
const tokenStore = useTokenStore()
const userStore = useUserStore()
const cartStore = useCartStore()

const user = computed(() => userStore.user)
const cartCount = computed(() => cartStore.cartCount)

const iconMap = {
  order: ProfileOutlined,
  address: EnvironmentOutlined,
  cart: ShoppingCartOutlined,
  message: MessageOutlined,
}

async function loadUser() {
  try {
    const info = await getUser()
    userStore.updateUser({
      isLogin: true,
      username: info.username,
      id: info.id,
      avatar: info.avatar || '/icon/avatar_default.png',
      order_count: info.order_count,
      address_count: info.address_count,
    })
  } catch {
    // 拦截器已处理未登录跳转
  }
}

async function onLogout() {
  try {
    await logout()
  } catch {
    // 即使接口失败也清空本地登录态
  }
  tokenStore.removeToken()
  userStore.removeUser()
  message.success('退出成功')
  router.push({ name: 'home' })
}

onMounted(loadUser)
</script>

<template>
  <div class="page-container py-5">
    <section class="overflow-hidden rounded-xl bg-white shadow-sm">
      <div
        class="relative h-40 bg-cover bg-center"
        :style="{ backgroundImage: `url(${userBackground})` }"
      >
        <div class="absolute inset-0 bg-gradient-to-r from-[#ff6a00]/85 to-[#c2410c]/70" />
        <div class="relative z-10 flex h-full items-center justify-between px-8 text-white">
          <div>
            <p class="text-sm text-white/80">个人中心</p>
            <h1 class="mt-1 text-2xl font-bold">你好，{{ user.username }}</h1>
          </div>
          <a-button class="!border-white/70 !bg-white/10 !text-white hover:!bg-white/20" @click="onLogout">
            <template #icon>
              <LogoutOutlined />
            </template>
            退出登录
          </a-button>
        </div>
      </div>

      <div class="relative flex items-end gap-5 px-8 pb-6">
        <a-avatar
          :src="user.avatar || '/icon/avatar_default.png'"
          :size="96"
          class="-mt-10 border-4 border-white bg-white shadow-md"
        />
        <div class="flex-1 pb-1">
          <p class="text-xl font-bold text-gray-800">{{ user.username }}</p>
          <p class="mt-1 text-xs text-gray-400">ID：{{ user.id }} · 微商城会员</p>
        </div>
        <div class="flex gap-8 pb-1 text-center">
          <div>
            <p class="text-2xl font-bold text-[#ff6a00]">{{ user.order_count ?? 0 }}</p>
            <p class="mt-0.5 text-xs text-gray-400">全部订单</p>
          </div>
          <div>
            <p class="text-2xl font-bold text-[#ff6a00]">{{ user.address_count ?? 0 }}</p>
            <p class="mt-0.5 text-xs text-gray-400">收货地址</p>
          </div>
          <div>
            <p class="text-2xl font-bold text-[#ff6a00]">{{ cartCount }}</p>
            <p class="mt-0.5 text-xs text-gray-400">购物车商品</p>
          </div>
        </div>
      </div>
    </section>

    <section class="mt-4 grid grid-cols-4 gap-4">
      <router-link
        v-for="link in userQuickLinks"
        :key="link.key"
        :to="link.to"
        class="group flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
      >
        <span
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-xl text-[#ff6a00] transition group-hover:bg-[#ff6a00] group-hover:text-white"
        >
          <component :is="iconMap[link.key]" />
        </span>
        <div class="min-w-0 flex-1">
          <p class="text-sm font-semibold text-gray-800">{{ link.title }}</p>
          <p class="ellipsis mt-1 text-xs text-gray-400">{{ link.desc }}</p>
        </div>
        <RightOutlined class="text-xs text-gray-300 group-hover:text-[#ff6a00]" />
      </router-link>
    </section>

    <section class="mt-4 grid grid-cols-[minmax(0,1fr)_320px] gap-4">
      <div class="rounded-xl bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
          <h2 class="text-base font-semibold text-gray-800">我的订单</h2>
          <router-link to="/order/list" class="flex items-center gap-1 text-xs text-gray-400 hover:text-[#ff6a00]">
            查看全部
            <RightOutlined />
          </router-link>
        </div>
        <div class="grid grid-cols-4 gap-3">
          <router-link
            v-for="item in userServiceItems"
            :key="item.key"
            to="/order/list"
            class="rounded-xl border border-gray-100 py-5 text-center transition hover:border-orange-200 hover:bg-orange-50/50"
          >
            <p class="text-sm text-gray-600">{{ item.label }}</p>
          </router-link>
        </div>
      </div>

      <div class="rounded-xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 border-b border-gray-100 pb-3 text-base font-semibold text-gray-800">
          账户信息
        </h2>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-400">用户名</span>
            <span class="text-gray-700">{{ user.username }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">会员等级</span>
            <a-tag color="orange">普通会员</a-tag>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">收货地址</span>
            <span class="text-gray-700">{{ user.address_count ?? 0 }} 个</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-400">购物车</span>
            <span class="text-gray-700">{{ cartCount }} 件</span>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
