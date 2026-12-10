<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { RightOutlined } from '@antdv-next/icons'
import { getCategoryList } from '@/api/category'
import type { CategoryItem } from '@/api/category/model'
import { getGoodsList } from '@/api/goods'
import type { GoodsItem } from '@/api/goods/model'
import GoodsCard from '@/components/common/GoodsCard.vue'
import { categorySlogans, defaultCategoryImage } from './data'

const categories = ref<CategoryItem[]>([])
const activeId = ref<number>(0)
const hotGoods = ref<GoodsItem[]>([])
const loading = ref(true)
const loadingGoods = ref(false)

const activeCategory = computed(
  () => categories.value.find((item) => item.id === activeId.value) ?? null,
)

const slogan = computed(() =>
  activeCategory.value
    ? categorySlogans[activeCategory.value.name] || '精选好物，品质保障'
    : '精选好物，品质保障',
)

async function loadCategories() {
  loading.value = true
  try {
    const data = await getCategoryList()
    categories.value = data
    if (data.length > 0 && !activeId.value) {
      activeId.value = data[0].id
    }
  } catch {
    categories.value = []
  } finally {
    loading.value = false
  }
}

async function loadHotGoods() {
  if (!activeId.value) {
    hotGoods.value = []
    return
  }

  loadingGoods.value = true
  try {
    hotGoods.value = (await getGoodsList({ category_id: activeId.value })).slice(0, 4)
  } catch {
    hotGoods.value = []
  } finally {
    loadingGoods.value = false
  }
}

watch(activeId, () => {
  loadHotGoods()
})

onMounted(loadCategories)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>商品分类</a-breadcrumb-item>
    </a-breadcrumb>

    <div v-if="loading" class="rounded-xl bg-white p-8">
      <a-skeleton active :paragraph="{ rows: 8 }" />
    </div>

    <div v-else-if="categories.length === 0" class="rounded-xl bg-white py-16">
      <a-empty description="暂无分类数据" />
    </div>

    <div v-else class="grid grid-cols-[220px_minmax(0,1fr)] gap-4">
      <aside class="self-start rounded-xl bg-white p-2 shadow-sm">
        <h2 class="px-3 pb-2 pt-2 text-sm font-semibold text-gray-800">全部分类</h2>
        <button
          v-for="category in categories"
          :key="category.id"
          type="button"
          class="flex w-full items-center gap-2 rounded-lg px-3 py-3 text-left text-sm transition"
          :class="
            category.id === activeId
              ? 'bg-orange-50 font-semibold text-[#ff6a00]'
              : 'text-gray-600 hover:bg-gray-50'
          "
          @click="activeId = category.id"
        >
          <img
            :src="category.image || defaultCategoryImage"
            :alt="category.name"
            class="h-6 w-6 object-contain"
          />
          <span class="flex-1">{{ category.name }}</span>
          <RightOutlined class="text-[10px] text-gray-300" />
        </button>
      </aside>

      <section class="min-h-[520px] rounded-xl bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between border-b border-gray-100 pb-4">
          <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ activeCategory?.name }}</h2>
            <p class="mt-1 text-sm text-gray-400">{{ slogan }}</p>
          </div>
          <router-link
            :to="{ name: 'goodslist', params: { category_id: activeCategory?.id } }"
            class="flex items-center gap-1 rounded-full border border-gray-200 px-4 py-1.5 text-sm text-gray-500 transition hover:border-[#ff6a00] hover:text-[#ff6a00]"
          >
            查看全部
            <RightOutlined class="text-xs" />
          </router-link>
        </div>

        <div class="grid grid-cols-4 gap-4">
          <router-link
            v-for="child in activeCategory?.allchildren ?? []"
            :key="child.id"
            :to="{ name: 'goodslist', params: { category_id: child.id } }"
            class="group rounded-xl border border-gray-100 p-3 text-center transition hover:border-orange-200 hover:bg-orange-50/50 hover:shadow-sm"
          >
            <div class="mx-auto mb-3 aspect-square w-full overflow-hidden rounded-lg bg-gray-50">
              <img
                :src="child.image || defaultCategoryImage"
                :alt="child.name"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
              />
            </div>
            <span class="text-sm text-gray-700 group-hover:text-[#ff6a00]">{{ child.name }}</span>
          </router-link>
        </div>

        <div class="mt-8">
          <h3 class="mb-3 text-base font-semibold text-gray-800">分类热销</h3>
          <div v-if="loadingGoods" class="grid grid-cols-4 gap-4">
            <a-skeleton v-for="index in 4" :key="index" active :paragraph="{ rows: 2 }" />
          </div>
          <div v-else-if="hotGoods.length === 0" class="py-8">
            <a-empty description="该分类暂无商品" />
          </div>
          <div v-else class="grid grid-cols-4 gap-4">
            <GoodsCard v-for="goods in hotGoods" :key="goods.id" :goods="goods" />
          </div>
        </div>
      </section>
    </div>
  </div>
</template>
