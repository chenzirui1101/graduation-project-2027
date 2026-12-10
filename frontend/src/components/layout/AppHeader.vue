<script setup lang="ts">
import { computed, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { message } from 'antdv-next'
import {
  CustomerServiceOutlined,
  HeartOutlined,
  SearchOutlined,
  ShoppingCartOutlined,
  UserOutlined,
} from '@antdv-next/icons'
import { useTokenStore } from '@/stores/token'
import { useUserStore } from '@/stores/user'
import { useCartStore } from '@/stores/cart'
import { logout } from '@/api/auth'

const router = useRouter()
const route = useRoute()
const tokenStore = useTokenStore()
const userStore = useUserStore()
const cartStore = useCartStore()

const keyword = ref('')
const searchFocused = ref(false)

const isLogin = computed(() => tokenStore.token !== '' && userStore.user.isLogin)
const cartCount = computed(() => cartStore.cartCount)

/**
 * 导航高亮跟随当前页面，而不是依赖 router-link-active。
 * 原因：to="/" 会匹配所有子路由，导致首页一直处于选中状态。
 */
const activeNav = computed<string>(() => {
  const name = String(route.name ?? '')

  if (name === 'home') {
    return 'home'
  }

  if (['category', 'goodslist', 'goodsinfo'].includes(name)) {
    return 'category'
  }

  if (name === 'message') {
    return 'message'
  }

  if (name === 'cart' || name === 'order_create') {
    return 'cart'
  }

  if (
    name === 'user' ||
    name === 'order_list' ||
    name === 'order_show' ||
    name.startsWith('address')
  ) {
    return 'user'
  }

  return ''
})

function onSearch(value: string) {
  const text = value.trim()
  if (!text) {
    return
  }
  router.push({ name: 'goodslist', query: { keyword: text } })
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
</script>

<template>
  <header class="sticky top-0 z-50 bg-white shadow-[0_2px_8px_rgba(0,0,0,0.04)]">
    <div class="border-b border-gray-100 bg-[#fafafa] text-xs text-gray-500">
      <div class="page-container flex h-8 items-center justify-between">
        <span>欢迎来到微商城，品质好物一站购齐！</span>
        <div class="flex items-center gap-4">
          <template v-if="isLogin">
            <router-link to="/user" class="hover:text-[#ff6a00]">
              {{ userStore.user.username }}
            </router-link>
            <a class="cursor-pointer hover:text-[#ff6a00]" @click="onLogout">退出登录</a>
          </template>
          <template v-else>
            <router-link to="/login" class="hover:text-[#ff6a00]">登录</router-link>
            <router-link to="/register" class="hover:text-[#ff6a00]">注册</router-link>
          </template>
          <router-link to="/order/list" class="hover:text-[#ff6a00]">我的订单</router-link>
          <router-link to="/user/address" class="hover:text-[#ff6a00]">收货地址</router-link>
          <span class="flex items-center gap-1">
            <CustomerServiceOutlined />
            客服热线 400-888-8888
          </span>
        </div>
      </div>
    </div>

    <div class="page-container flex h-20 items-center gap-8">
      <router-link to="/" class="flex shrink-0 items-center gap-2">
        <span class="text-2xl font-extrabold tracking-wide text-[#ff6a00]">微商城</span>
        <span class="rounded bg-orange-50 px-2 py-0.5 text-xs text-orange-500">WEI SHOP</span>
      </router-link>

      <div class="max-w-xl flex-1">
        <a-input-search
          v-model:value="keyword"
          size="large"
          placeholder="搜索商品，发现好物"
          enter-button="搜索"
          @search="onSearch"
          @focus="searchFocused = true"
          @blur="searchFocused = false"
        >
          <template #prefix>
            <SearchOutlined class="text-gray-400" />
          </template>
        </a-input-search>
        <div v-if="searchFocused" class="mt-1 flex gap-3 text-xs text-gray-400">
          <span>热门搜索：</span>
          <span class="cursor-pointer hover:text-[#ff6a00]" @click="onSearch('玩具')">玩具</span>
          <span class="cursor-pointer hover:text-[#ff6a00]" @click="onSearch('沙发')">沙发</span>
          <span class="cursor-pointer hover:text-[#ff6a00]" @click="onSearch('连衣裙')">连衣裙</span>
        </div>
      </div>

      <div class="flex items-center gap-5 text-sm text-gray-600">
        <router-link to="/cart" class="flex items-center gap-2 hover:text-[#ff6a00]">
          <a-badge :count="cartCount" :offset="[2, -2]">
            <ShoppingCartOutlined class="text-xl" />
          </a-badge>
          <span>购物车</span>
        </router-link>
        <router-link to="/user" class="flex items-center gap-2 hover:text-[#ff6a00]">
          <UserOutlined class="text-xl" />
          <span>个人中心</span>
        </router-link>
        <router-link to="/message" class="flex items-center gap-2 hover:text-[#ff6a00]">
          <HeartOutlined class="text-xl" />
          <span>消息</span>
        </router-link>
      </div>
    </div>

    <nav class="border-t border-gray-100">
      <div class="page-container flex h-11 items-center gap-8 text-sm text-gray-600">
        <router-link to="/" class="nav-link" :class="{ 'nav-link-active': activeNav === 'home' }">
          首页
        </router-link>
        <router-link
          to="/category"
          class="nav-link"
          :class="{ 'nav-link-active': activeNav === 'category' }"
        >
          全部分类
        </router-link>
        <router-link
          to="/message"
          class="nav-link"
          :class="{ 'nav-link-active': activeNav === 'message' }"
        >
          消息中心
        </router-link>
        <router-link
          to="/cart"
          class="nav-link"
          :class="{ 'nav-link-active': activeNav === 'cart' }"
        >
          购物车
        </router-link>
        <router-link
          to="/user"
          class="nav-link"
          :class="{ 'nav-link-active': activeNav === 'user' }"
        >
          我的
        </router-link>
        <span class="ml-auto text-xs text-gray-400">正品保障 · 极速发货 · 七天无理由退换</span>
      </div>
    </nav>
  </header>
</template>

<style scoped>
.nav-link {
  position: relative;
  line-height: 44px;
  transition: color 0.2s;
}

.nav-link:hover {
  color: #ff6a00;
}

.nav-link-active {
  color: #ff6a00;
  font-weight: 600;
}

.nav-link-active::after {
  position: absolute;
  right: 0;
  bottom: 0;
  left: 0;
  height: 2px;
  background: #ff6a00;
  content: '';
}
</style>
