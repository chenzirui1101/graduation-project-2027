<script setup lang="ts">
import { computed } from 'vue'
import type { GoodsItem } from '@/api/goods/model'

const props = defineProps<{
  goods: GoodsItem
}>()

const price = computed(() => Number(props.goods.price).toFixed(2))
</script>

<template>
  <router-link
    :to="{ name: 'goodsinfo', params: { id: goods.id } }"
    class="group block overflow-hidden rounded-xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
  >
    <div class="aspect-square overflow-hidden bg-gray-50">
      <img
        :src="goods.image"
        :alt="goods.name"
        loading="lazy"
        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
      />
    </div>
    <div class="p-3">
      <h3 class="ellipsis-2 h-10 text-sm leading-5 text-gray-700 group-hover:text-[#ff6a00]">
        {{ goods.name }}
      </h3>
      <div class="mt-2 flex items-end justify-between">
        <span class="price text-lg">
          <span class="text-xs">¥</span>
          {{ price }}
        </span>
        <span class="text-xs text-gray-400">已售 {{ goods.sales ?? 0 }}</span>
      </div>
      <div class="mt-1 text-xs text-gray-400">库存 {{ goods.num }} 件</div>
    </div>
  </router-link>
</template>
