<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { LockOutlined, SafetyCertificateOutlined, UserOutlined } from '@antdv-next/icons'
import { login } from '@/api/auth'
import { useTokenStore } from '@/stores/token'
import { useUserStore } from '@/stores/user'
import { brandStats, demoAccount, loginFeatures } from './data'

const router = useRouter()
const route = useRoute()
const tokenStore = useTokenStore()
const userStore = useUserStore()

const formRef = ref()
const loading = ref(false)

const form = reactive({
  username: '',
  password: '',
  remember: true,
})

const rules = {
  username: [{ required: true, message: '请输入用户名', trigger: 'blur' }],
  password: [
    { required: true, message: '请输入密码', trigger: 'blur' },
    { min: 6, message: '密码长度不能少于 6 位', trigger: 'blur' },
  ],
}

function fillDemo() {
  form.username = demoAccount.username
  form.password = demoAccount.password
}

function onForgot() {
  message.info('请联系客服 400-888-8888 重置密码')
}

async function onSubmit() {
  loading.value = true
  try {
    const result = await login({
      username: form.username.trim(),
      password: form.password,
    })

    tokenStore.updateToken(result.session_id)
    userStore.updateUser({
      isLogin: true,
      username: result.username,
      id: result.id,
      avatar: result.avatar || '/icon/avatar_default.png',
    })

    message.success('登录成功')

    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/user'
    router.replace(redirect)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen bg-white">
    <div class="relative hidden w-1/2 overflow-hidden lg:block">
      <img src="/images/banner1.jpg" alt="微商城" class="absolute inset-0 h-full w-full object-cover" />
      <div class="absolute inset-0 bg-gradient-to-br from-[#ff6a00]/95 via-[#ff6a00]/85 to-[#c2410c]/90" />
      <div class="relative z-10 flex h-full flex-col justify-between p-12 text-white">
        <router-link to="/" class="text-3xl font-extrabold tracking-wide">微商城</router-link>

        <div>
          <h2 class="max-w-md text-4xl font-bold leading-tight">
            品质好物
            <br />
            一站购齐
          </h2>
          <p class="mt-4 max-w-md text-sm text-white/80">
            微商城 WeiShop，精选母婴、家居、服饰、生鲜、运动与美妆好物，让每一次购物都安心、省心。
          </p>

          <ul class="mt-8 space-y-3 text-sm">
            <li v-for="item in loginFeatures" :key="item" class="flex items-center gap-2">
              <SafetyCertificateOutlined class="text-white/90" />
              <span class="text-white/90">{{ item }}</span>
            </li>
          </ul>
        </div>

        <div class="flex gap-10">
          <div v-for="stat in brandStats" :key="stat.label">
            <p class="text-2xl font-bold">{{ stat.value }}</p>
            <p class="mt-1 text-xs text-white/70">{{ stat.label }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="flex w-full flex-col justify-center px-6 py-10 lg:w-1/2">
      <div class="mx-auto w-full max-w-[400px]">
        <router-link to="/" class="mb-8 inline-block text-2xl font-extrabold text-[#ff6a00] lg:hidden">
          微商城
        </router-link>

        <h1 class="text-3xl font-bold text-gray-800">欢迎回来</h1>
        <p class="mt-2 text-sm text-gray-400">登录微商城，继续你的品质购物之旅</p>

        <a-form
          ref="formRef"
          :model="form"
          :rules="rules"
          layout="vertical"
          class="mt-8"
          @finish="onSubmit"
        >
          <a-form-item label="用户名" name="username">
            <a-input v-model:value="form.username" size="large" placeholder="请输入用户名" allow-clear>
              <template #prefix>
                <UserOutlined class="text-gray-400" />
              </template>
            </a-input>
          </a-form-item>

          <a-form-item label="密码" name="password">
            <a-input-password
              v-model:value="form.password"
              size="large"
              placeholder="请输入密码"
              visibility-toggle
            >
              <template #prefix>
                <LockOutlined class="text-gray-400" />
              </template>
            </a-input-password>
          </a-form-item>

          <div class="mb-4 flex items-center justify-between">
            <a-checkbox v-model:checked="form.remember">记住我</a-checkbox>
            <a class="text-sm text-[#ff6a00]" @click="onForgot">忘记密码？</a>
          </div>

          <a-button
            type="primary"
            size="large"
            html-type="submit"
            block
            :loading="loading"
            class="h-11"
          >
            登录
          </a-button>
        </a-form>

        <div class="mt-4 flex items-center justify-between text-sm text-gray-400">
          <span>还没有账号？</span>
          <router-link to="/register" class="font-medium text-[#ff6a00]">立即注册</router-link>
        </div>

        <div class="mt-8 rounded-xl border border-dashed border-orange-200 bg-orange-50/50 p-4 text-xs text-gray-500">
          <p class="mb-1 font-medium text-gray-700">演示账号</p>
          <p>用户名：demo　密码：123456</p>
          <a class="mt-1 inline-block text-[#ff6a00]" @click="fillDemo">一键填入演示账号</a>
        </div>

        <router-link to="/" class="mt-8 block text-center text-xs text-gray-400 hover:text-[#ff6a00]">
          返回首页
        </router-link>
      </div>
    </div>
  </div>
</template>
