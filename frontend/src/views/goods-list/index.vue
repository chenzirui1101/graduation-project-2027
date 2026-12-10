<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getGoodsList } from '@/api/goods'
import type { GoodsItem } from '@/api/goods/model'
import { getCategoryList } from '@/api/category'
import GoodsCard from '@/components/common/GoodsCard.vue'
import { PAGE_SIZE, sortOptions, type SortType } from './data'

const props = defineProps<{
  category_id?: string
}>()

const route = useRoute()

const goodsList = ref<GoodsItem[]>([])
const lastId = ref(0)
const loading = ref(false)
const loadingMore = ref(false)
const isLast = ref(false)
const categoryName = ref('全部商品')
const sortType = ref<SortType>('default')
const initialized = ref(false)

const keyword = computed(() => String(route.query.keyword ?? '').trim())

const sortedGoods = computed(() => {
  if (sortType.value === 'priceAsc') {
    return [...goodsList.value].sort((a, b) => Number(a.price) - Number(b.price))
  }
  if (sortType.value === 'priceDesc') {
    return [...goodsList.value].sort((a, b) => Number(b.price) - Number(a.price))
  }
  return goodsList.value
})

async function resolveCategoryName() {
  if (!props.category_id || props.category_id === '0' || keyword.value) {
    categoryName.value = keyword.value ? `搜索 “${keyword.value}”` : '全部商品'
    return
  }

  try {
    const categories = await getCategoryList()
    for (const parent of categories) {
      if (String(parent.id) === String(props.category_id)) {
        categoryName.value = parent.name
        return
      }
      const child = parent.allchildren.find(
        (item) => String(item.id) === String(props.category_id),
      )
      if (child) {
        categoryName.value = child.name
        return
      }
    }
    categoryName.value = '商品列表'
  } catch {
    categoryName.value = '商品列表'
  }
}

async function loadGoods(reset = false) {
  if (reset) {
    goodsList.value = []
    lastId.value = 0
    isLast.value = false
  }

  if (reset) {
    loading.value = true
  } else {
    loadingMore.value = true
  }

  try {
    const data = await getGoodsList({
      category_id:
        props.category_id && props.category_id !== '0' ? props.category_id : undefined,
      last_id: lastId.value || undefined,
      keyword: keyword.value || undefined,
    })

    if (data.length > 0) {
      goodsList.value = reset ? data : goodsList.value.concat(data)
      lastId.value = Number(data[data.length - 1].id)
      isLast.value = data.length < PAGE_SIZE
    } else {
      isLast.value = true
    }
  } catch {
    if (reset) {
      goodsList.value = []
    }
  } finally {
    loading.value = false
    loadingMore.value = false
    initialized.value = true
  }
}

async function reload() {
  await resolveCategoryName()
  await loadGoods(true)
}

watch(
  () => [props.category_id, route.query.keyword],
  () => {
    if (initialized.value) {
      reload()
    }
  },
)

onMounted(reload)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>
        <router-link to="/category">商品分类</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>{{ categoryName }}</a-breadcrumb-item>
    </a-breadcrumb>

    <section class="rounded-xl bg-white p-5 shadow-sm">
      <div class="flex items-end justify-between border-b border-gray-100 pb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">{{ categoryName }}</h1>
          <p class="mt-1 text-xs text-gray-400">
            已加载 {{ goodsList.length }} 件商品
            <span v-if="keyword" class="ml-2">关键词：{{ keyword }}</span>
          </p>
        </div>
        <div class="flex items-center gap-2 text-sm">
          <button
            v-for="option in sortOptions"
            :key="option.value"
            type="button"
            class="rounded-full px-4 py-1.5 transition"
            :class="
              sortType === option.value
                ? 'bg-[#ff6a00] text-white'
                : 'bg-gray-50 text-gray-500 hover:text-[#ff6a00]'
            "
            @click="sortType = option.value"
          >
            {{ option.label }}
          </button>
        </div>
      </div>

      <div v-if="loading" class="mt-6 grid grid-cols-4 gap-4">
        <a-skeleton v-for="index in 8" :key="index" active :paragraph="{ rows: 3 }" />
      </div>

      <div v-else-if="goodsList.length === 0" class="py-16">
        <a-empty description="没有找到相关商品，换个关键词试试吧">
          <router-link to="/category">
            <a-button type="primary">去逛逛其他分类</a-button>
          </router-link>
        </a-empty>
      </div>

      <template v-else>
        <div class="mt-5 grid grid-cols-4 gap-4">
          <GoodsCard v-for="goods in sortedGoods" :key="goods.id" :goods="goods" />
        </div>

        <div class="mt-8 flex justify-center">
          <a-button
            v-if="!isLast"
            type="primary"
            size="large"
            :loading="loadingMore"
            class="min-w-[180px]"
            @click="loadGoods(false)"
          >
            加载更多
          </a-button>
          <span v-else class="text-sm text-gray-400">—— 已经到达底部啦 ——</span>
        </div>
      </template>
    </section>
  </div>
</template>
