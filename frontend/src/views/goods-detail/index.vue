<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'antdv-next'
import {
  SafetyCertificateOutlined,
  ShoppingCartOutlined,
  ShoppingOutlined,
  ThunderboltOutlined,
} from '@antdv-next/icons'
import { getGoodsInfo, getGoodsList } from '@/api/goods'
import type { GoodsDetail, GoodsItem } from '@/api/goods/model'
import { useCartStore } from '@/stores/cart'
import GoodsCard from '@/components/common/GoodsCard.vue'
import { goodsServices } from './data'

const props = defineProps<{
  id: string
}>()

const router = useRouter()
const cartStore = useCartStore()

const goods = ref<GoodsDetail | null>(null)
const related = ref<GoodsItem[]>([])
const activeImage = ref('')
const count = ref(1)
const loading = ref(true)
const notFound = ref(false)

const price = computed(() => Number(goods.value?.price ?? 0).toFixed(2))
const inStock = computed(() => Number(goods.value?.num ?? 0) > 0)

async function loadGoods() {
  loading.value = true
  notFound.value = false
  goods.value = null
  activeImage.value = ''
  count.value = 1

  try {
    const data = await getGoodsInfo(props.id)

    if (!data) {
      notFound.value = true
      return
    }

    goods.value = data
    activeImage.value = data.album[0]?.img || data.image
    loadRelated(data.category_id)
  } catch {
    notFound.value = true
  } finally {
    loading.value = false
  }
}

async function loadRelated(categoryId?: number) {
  if (!categoryId) {
    related.value = []
    return
  }

  try {
    const data = await getGoodsList({ category_id: categoryId })
    related.value = data.filter((item) => Number(item.id) !== Number(props.id)).slice(0, 4)
  } catch {
    related.value = []
  }
}

function addCart() {
  if (!goods.value || !inStock.value) {
    message.warning('商品库存不足')
    return
  }

  cartStore.addToCart({
    id: Number(goods.value.id),
    count: count.value,
    num: goods.value.num,
  })
  message.success(`已将 ${count.value} 件商品加入购物车`)
}

function buyNow() {
  if (!goods.value || !inStock.value) {
    message.warning('商品库存不足')
    return
  }

  cartStore.quickBuy({
    id: Number(goods.value.id),
    count: count.value,
    num: goods.value.num,
  })
  router.push({ name: 'order_create' })
}

function onClickCart() {
  router.push({ name: 'cart' })
}

watch(
  () => props.id,
  () => loadGoods(),
)

onMounted(loadGoods)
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
      <a-breadcrumb-item>商品详情</a-breadcrumb-item>
    </a-breadcrumb>

    <div v-if="loading" class="rounded-xl bg-white p-8">
      <a-skeleton active :paragraph="{ rows: 10 }" />
    </div>

    <a-result
      v-else-if="notFound || !goods"
      status="404"
      title="商品不存在或已下架"
      sub-title="该商品可能已经售罄或下架，去看看其他好物吧"
    >
      <template #extra>
        <router-link to="/goodslist">
          <a-button type="primary">返回商品列表</a-button>
        </router-link>
      </template>
    </a-result>

    <template v-else>
      <section class="grid grid-cols-[460px_minmax(0,1fr)] gap-8 rounded-xl bg-white p-6 shadow-sm">
        <div>
          <div class="aspect-square overflow-hidden rounded-xl border border-gray-100 bg-gray-50">
            <img
              :src="activeImage || goods.image"
              :alt="goods.name"
              class="h-full w-full object-cover"
            />
          </div>
          <div class="mt-3 flex gap-3">
            <button
              v-for="album in goods.album"
              :key="album.id"
              type="button"
              class="h-16 w-16 overflow-hidden rounded-lg border-2 transition"
              :class="
                activeImage === album.img
                  ? 'border-[#ff6a00]'
                  : 'border-transparent hover:border-orange-200'
              "
              @click="activeImage = album.img"
            >
              <img :src="album.img" alt="商品图" class="h-full w-full object-cover" />
            </button>
          </div>
        </div>

        <div class="flex flex-col">
          <h1 class="text-2xl font-bold leading-9 text-gray-800">{{ goods.name }}</h1>
          <p class="mt-2 text-sm text-gray-400">
            甄选品质好物 · 正品保障 · 极速发货 · 七天无理由退换
          </p>

          <div class="mt-5 rounded-xl bg-orange-50/70 p-5">
            <div class="flex items-end gap-3">
              <span class="price text-3xl">
                <span class="text-base">¥</span>
                {{ price }}
              </span>
              <span class="pb-1 text-xs text-gray-400 line-through">
                ¥{{ (Number(goods.price) * 1.2).toFixed(2) }}
              </span>
            </div>
            <div class="mt-3 flex gap-6 text-xs text-gray-500">
              <span>已售 {{ goods.sales ?? 0 }} 件</span>
              <span>库存 {{ goods.num }} 件</span>
              <span>累计评价 {{ Math.max(0, Math.floor((goods.sales ?? 0) / 3)) }} 条</span>
            </div>
          </div>

          <div class="mt-5 flex items-center gap-4 border-b border-gray-100 pb-5 text-sm">
            <span class="w-16 text-gray-400">数量</span>
            <a-input-number
              v-model:value="count"
              :min="1"
              :max="Math.max(goods.num, 1)"
              :disabled="!inStock"
            />
            <span class="text-xs text-gray-400">
              {{ inStock ? `最多可购买 ${goods.num} 件` : '暂时缺货' }}
            </span>
          </div>

          <div class="mt-6 flex gap-3">
            <a-button
              size="large"
              class="min-w-[150px]"
              :disabled="!inStock"
              @click="addCart"
            >
              <template #icon>
                <ShoppingCartOutlined />
              </template>
              加入购物车
            </a-button>
            <a-button
              type="primary"
              size="large"
              class="min-w-[150px]"
              :disabled="!inStock"
              @click="buyNow"
            >
              <template #icon>
                <ThunderboltOutlined />
              </template>
              立即购买
            </a-button>
            <a-button size="large" @click="onClickCart">
              <template #icon>
                <ShoppingOutlined />
              </template>
              购物车
            </a-button>
          </div>

          <div class="mt-6 grid grid-cols-2 gap-3 rounded-xl bg-gray-50 p-4 text-xs text-gray-500">
            <div v-for="service in goodsServices" :key="service.title" class="flex items-center gap-2">
              <SafetyCertificateOutlined class="text-[#ff6a00]" />
              <span class="font-medium text-gray-700">{{ service.title }}</span>
              <span class="text-gray-400">{{ service.desc }}</span>
            </div>
          </div>
        </div>
      </section>

      <section class="mt-4 rounded-xl bg-white p-6 shadow-sm">
        <div class="mb-5 border-b border-gray-100 pb-3">
          <h2 class="text-lg font-bold text-gray-800">商品详情</h2>
        </div>
        <div class="goods-content text-sm leading-7 text-gray-600" v-html="goods.content" />
      </section>

      <section v-if="related.length > 0" class="mt-6">
        <div class="mb-4 flex items-end justify-between">
          <h2 class="text-xl font-bold text-gray-800">相关推荐</h2>
          <router-link
            :to="{ name: 'goodslist', params: { category_id: goods.category_id } }"
            class="text-sm text-gray-400 hover:text-[#ff6a00]"
          >
            查看更多
          </router-link>
        </div>
        <div class="grid grid-cols-4 gap-4">
          <GoodsCard v-for="item in related" :key="item.id" :goods="item" />
        </div>
      </section>
    </template>
  </div>
</template>

<style scoped>
.goods-content :deep(img) {
  max-width: 100%;
  height: auto;
  margin: 12px 0;
  border-radius: 8px;
}

.goods-content :deep(h3) {
  margin: 16px 0 8px;
  font-size: 16px;
  font-weight: 600;
  color: #1f2329;
}

.goods-content :deep(p) {
  margin: 8px 0;
}
</style>
