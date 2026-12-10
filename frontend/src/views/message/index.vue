<script setup lang="ts">
import { computed, ref } from 'vue'
import { BellOutlined } from '@antdv-next/icons'
import { messageList, type MessageItem } from './data'

const messages = ref<MessageItem[]>(messageList.map((item) => ({ ...item })))
const visible = ref(false)
const current = ref<MessageItem | null>(null)

const unreadCount = computed(() => messages.value.filter((item) => item.unread).length)

function openMessage(item: MessageItem) {
  current.value = item
  item.unread = false
  visible.value = true
}
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>消息中心</a-breadcrumb-item>
    </a-breadcrumb>

    <section class="rounded-xl bg-white p-6 shadow-sm">
      <div class="mb-4 flex items-end justify-between border-b border-gray-100 pb-4">
        <div>
          <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-800">
            <BellOutlined class="text-[#ff6a00]" />
            消息中心
          </h1>
          <p class="mt-1 text-xs text-gray-400">
            共 {{ messages.length }} 条消息，{{ unreadCount }} 条未读
          </p>
        </div>
        <a-tag color="orange">{{ unreadCount }} 条未读</a-tag>
      </div>

      <div class="divide-y divide-gray-100">
        <button
          v-for="item in messages"
          :key="item.id"
          type="button"
          class="flex w-full items-center gap-4 py-4 text-left transition hover:bg-gray-50"
          @click="openMessage(item)"
        >
          <a-badge :dot="item.unread" :offset="[-4, 4]">
            <a-avatar :src="item.avatar" :size="48" />
          </a-badge>

          <div class="min-w-0 flex-1">
            <div class="flex items-center justify-between">
              <span class="text-sm font-semibold text-gray-800">{{ item.title }}</span>
              <span class="text-xs text-gray-400">{{ item.time }}</span>
            </div>
            <p class="ellipsis mt-1 text-sm text-gray-500">{{ item.label }}</p>
          </div>

          <span class="text-xs text-gray-300">查看详情</span>
        </button>
      </div>
    </section>

    <a-modal v-model:open="visible" :title="current?.title" :footer="null" width="560px">
      <div class="py-2 text-sm leading-7 text-gray-600">
        <p class="mb-3 text-xs text-gray-400">{{ current?.time }} · {{ current?.label }}</p>
        <p>{{ current?.content }}</p>
      </div>
    </a-modal>
  </div>
</template>
