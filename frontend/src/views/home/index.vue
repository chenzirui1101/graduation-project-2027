<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { RightOutlined } from '@antdv-next/icons'
import { getImglist } from '@/api/home'
import type { BannerItem } from '@/api/home/model'
import { getCategoryList } from '@/api/category'
import type { CategoryItem } from '@/api/category/model'
import { getGoodsList } from '@/api/goods'
import type { GoodsItem } from '@/api/goods/model'
import GoodsCard from '@/components/common/GoodsCard.vue'
import { fallbackBanner, homeMenus, homeServices } from './data'

const banners = ref<BannerItem[]>([])
const categories = ref<CategoryItem[]>([])
const goodsList = ref<GoodsItem[]>([])
const loadingBanner = ref(true)
const loadingGoods = ref(true)

async function loadBanners() {
  try {
    const data = await getImglist()
    banners.value = data && data.length > 0 ? data : [fallbackBanner]
  } catch {
    banners.value = [fallbackBanner]
  } finally {
    loadingBanner.value = false
  }
}

async function loadCategories() {
  try {
    categories.value = await getCategoryList()
  } catch {
    categories.value = []
  }
}

async function loadGoods() {
  loadingGoods.value = true
  try {
    goodsList.value = await getGoodsList()
  } catch {
    goodsList.value = []
  } finally {
    loadingGoods.value = false
  }
}

onMounted(() => {
  loadBanners()
  loadCategories()
  loadGoods()
})
</script>

<template>
  <div class="page-container py-5">
    <div class="grid grid-cols-[220px_minmax(0,1fr)] gap-4">
      <aside class="rounded-xl bg-white p-2 shadow-sm">
        <h2 class="mb-1 px-3 pt-2 text-sm font-semibold text-gray-800">全部分类</h2>
        <router-link
          v-for="category in categories"
          :key="category.id"
          :to="{ name: 'goodslist', params: { category_id: category.id } }"
          class="group flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-orange-50 hover:text-[#ff6a00]"
        >
          <img :src="category.image" :alt="category.name" class="h-5 w-5 object-contain" />
          <span class="flex-1">{{ category.name }}</span>
          <RightOutlined class="text-[10px] text-gray-300 group-hover:text-[#ff6a00]" />
        </router-link>
        <router-link
          to="/category"
          class="mt-1 flex items-center justify-center rounded-lg border border-dashed border-gray-200 py-2 text-xs text-gray-400 hover:border-[#ff6a00] hover:text-[#ff6a00]"
        >
          查看全部分类
        </router-link>
      </aside>

      <section class="overflow-hidden rounded-xl bg-white shadow-sm">
        <a-skeleton v-if="loadingBanner" active :paragraph="{ rows: 5 }" class="p-6" />
        <a-carousel v-else autoplay :dots="true">
          <div v-for="banner in banners" :key="banner.id" class="relative h-[360px] w-full">
            <img :src="banner.image" :alt="banner.title" class="h-full w-full object-cover" />
            <div
              class="absolute inset-0 flex flex-col justify-center bg-gradient-to-r from-black/55 via-black/20 to-transparent px-12 text-white"
            >
              <p class="mb-2 text-sm tracking-[4px] text-white/80">WEI SHOP · 精选好物</p>
              <h1 class="mb-3 max-w-lg text-4xl font-bold">{{ banner.title }}</h1>
              <p class="mb-6 max-w-md text-sm text-white/80">
                品质生活，从一件好物开始。正品保障，极速发货，七天无理由退换。
              </p>
              <div>
                <router-link
                  to="/goodslist"
                  class="inline-block rounded-full bg-[#ff6a00] px-8 py-2.5 text-sm font-medium text-white transition hover:bg-[#e55f00]"
                >
                  立即选购
                </router-link>
              </div>
            </div>
          </div>
        </a-carousel>
      </section>
    </div>

    <section class="mt-4 grid grid-cols-10 gap-2 rounded-xl bg-white p-4 shadow-sm">
      <router-link
        v-for="menu in homeMenus"
        :key="menu.text"
        :to="menu.to"
        class="group flex flex-col items-center gap-2 rounded-lg py-3 transition hover:bg-orange-50"
      >
        <img
          :src="menu.icon"
          :alt="menu.text"
          class="h-10 w-10 object-contain transition group-hover:scale-110"
        />
        <span class="text-xs text-gray-600 group-hover:text-[#ff6a00]">{{ menu.text }}</span>
      </router-link>
    </section>

    <section class="mt-6">
      <div class="mb-4 flex items-end justify-between">
        <div>
          <h2 class="text-xl font-bold text-gray-800">热卖推荐</h2>
          <p class="mt-1 text-xs text-gray-400">精选高人气商品，品质与口碑之选</p>
        </div>
        <router-link
          to="/goodslist"
          class="flex items-center gap-1 text-sm text-gray-400 hover:text-[#ff6a00]"
        >
          查看更多
          <RightOutlined class="text-xs" />
        </router-link>
      </div>

      <div v-if="loadingGoods" class="grid grid-cols-4 gap-4">
        <a-skeleton v-for="index in 4" :key="index" active :paragraph="{ rows: 3 }" />
      </div>
      <div v-else-if="goodsList.length === 0" class="rounded-xl bg-white py-12">
        <a-empty description="暂无推荐商品" />
      </div>
      <div v-else class="grid grid-cols-4 gap-4">
        <GoodsCard v-for="goods in goodsList.slice(0, 8)" :key="goods.id" :goods="goods" />
      </div>
    </section>

    <section class="mt-6 grid grid-cols-4 gap-4 rounded-xl bg-white p-5 shadow-sm">
      <div v-for="service in homeServices" :key="service.title" class="text-center">
        <p class="mb-1 text-sm font-semibold text-gray-800">{{ service.title }}</p>
        <p class="text-xs text-gray-400">{{ service.desc }}</p>
      </div>
    </section>
  </div>
</template>
