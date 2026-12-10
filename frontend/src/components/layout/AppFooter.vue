<script setup lang="ts">
const serviceItems = [
  { title: '正品保障', desc: '品牌授权，假一赔十' },
  { title: '极速发货', desc: '48 小时内发货' },
  { title: '贴心服务', desc: '7 天无理由退换' },
  { title: '售后无忧', desc: '专业客服在线解答' },
]
</script>

<template>
  <footer class="mt-12 border-t border-gray-200 bg-white">
    <div class="page-container grid grid-cols-4 gap-6 border-b border-gray-100 py-8">
      <div v-for="item in serviceItems" :key="item.title" class="text-center">
        <p class="mb-1 text-base font-semibold text-gray-800">{{ item.title }}</p>
        <p class="text-xs text-gray-400">{{ item.desc }}</p>
      </div>
    </div>

    <div class="page-container flex flex-col items-center gap-2 py-6 text-xs text-gray-400">
      <div class="flex gap-6">
        <router-link to="/" class="hover:text-[#ff6a00]">关于微商城</router-link>
        <router-link to="/category" class="hover:text-[#ff6a00]">全部商品</router-link>
        <router-link to="/message" class="hover:text-[#ff6a00]">联系我们</router-link>
        <router-link to="/user/address" class="hover:text-[#ff6a00]">收货地址</router-link>
      </div>
      <p>© 2027 微商城 WeiShop · 毕业设计项目 · 仅供学习交流</p>
    </div>
  </footer>
</template>
