<script setup lang="ts">
import zhCN from 'antdv-next/locale/zh_CN'
</script>

<template>
  <a-config-provider
    :locale="zhCN"
    :theme="{
      token: {
        colorPrimary: '#ff6a00',
        colorLink: '#ff6a00',
        borderRadius: 8,
        fontSize: 14,
      },
    }"
  >
    <router-view />
  </a-config-provider>
</template>
