<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { LockOutlined, SafetyCertificateOutlined, UserOutlined } from '@antdv-next/icons'
import { register } from '@/api/auth'
import { useTokenStore } from '@/stores/token'
import { useUserStore } from '@/stores/user'
import { registerFeatures } from './data'

const router = useRouter()
const tokenStore = useTokenStore()
const userStore = useUserStore()

const loading = ref(false)
const agree = ref(true)

const form = reactive({
  username: '',
  password: '',
  confirmPassword: '',
})

const rules = {
  username: [
    { required: true, message: '请输入用户名', trigger: 'blur' },
    { min: 2, max: 50, message: '用户名长度为 2-50 个字符', trigger: 'blur' },
  ],
  password: [
    { required: true, message: '请输入密码', trigger: 'blur' },
    { min: 6, message: '密码长度不能少于 6 位', trigger: 'blur' },
  ],
  confirmPassword: [
    { required: true, message: '请再次输入密码', trigger: 'blur' },
    {
      validator: (_rule: unknown, value: string) => {
        if (!value) {
          return Promise.reject(new Error('请再次输入密码'))
        }
        if (value !== form.password) {
          return Promise.reject(new Error('两次输入的密码不一致'))
        }
        return Promise.resolve()
      },
      trigger: 'blur',
    },
  ],
}

async function onSubmit() {
  if (!agree.value) {
    message.warning('请先阅读并同意《用户注册协议》')
    return
  }

  loading.value = true
  try {
    const result = await register({
      username: form.username.trim(),
      password: form.password,
      confirmPassword: form.confirmPassword,
    })

    tokenStore.updateToken(result.session_id)
    userStore.updateUser({
      isLogin: true,
      username: result.username,
      id: result.id,
      avatar: result.avatar || '/icon/avatar_default.png',
    })

    message.success('注册成功，已自动登录')
    router.replace({ name: 'user' })
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen bg-white">
    <div class="relative hidden w-1/2 overflow-hidden lg:block">
      <img src="/images/banner2.jpg" alt="微商城" class="absolute inset-0 h-full w-full object-cover" />
      <div class="absolute inset-0 bg-gradient-to-br from-[#1f2937]/95 via-[#111827]/85 to-[#ff6a00]/80" />
      <div class="relative z-10 flex h-full flex-col justify-between p-12 text-white">
        <router-link to="/" class="text-3xl font-extrabold tracking-wide">微商城</router-link>

        <div>
          <h2 class="max-w-md text-4xl font-bold leading-tight">
            加入微商城
            <br />
            开启品质生活
          </h2>
          <p class="mt-4 max-w-md text-sm text-white/80">
            注册成为微商城会员，享受正品保障、极速发货、七天无理由退换等专属服务。
          </p>

          <ul class="mt-8 space-y-3 text-sm">
            <li v-for="item in registerFeatures" :key="item" class="flex items-center gap-2">
              <SafetyCertificateOutlined class="text-white/90" />
              <span class="text-white/90">{{ item }}</span>
            </li>
          </ul>
        </div>

        <p class="text-xs text-white/60">© 2027 微商城 WeiShop · 毕业设计项目</p>
      </div>
    </div>

    <div class="flex w-full flex-col justify-center px-6 py-10 lg:w-1/2">
      <div class="mx-auto w-full max-w-[400px]">
        <router-link to="/" class="mb-8 inline-block text-2xl font-extrabold text-[#ff6a00] lg:hidden">
          微商城
        </router-link>

        <h1 class="text-3xl font-bold text-gray-800">创建账号</h1>
        <p class="mt-2 text-sm text-gray-400">只需几步，即可加入微商城</p>

        <a-form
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
              placeholder="请输入密码（至少 6 位）"
              visibility-toggle
            >
              <template #prefix>
                <LockOutlined class="text-gray-400" />
              </template>
            </a-input-password>
          </a-form-item>

          <a-form-item label="确认密码" name="confirmPassword">
            <a-input-password
              v-model:value="form.confirmPassword"
              size="large"
              placeholder="请再次输入密码"
              visibility-toggle
            >
              <template #prefix>
                <LockOutlined class="text-gray-400" />
              </template>
            </a-input-password>
          </a-form-item>

          <a-checkbox v-model:checked="agree" class="mb-4 text-sm text-gray-500">
            我已阅读并同意
            <a class="text-[#ff6a00]">《用户注册协议》</a>
            与
            <a class="text-[#ff6a00]">《隐私政策》</a>
          </a-checkbox>

          <a-button
            type="primary"
            size="large"
            html-type="submit"
            block
            :loading="loading"
            class="h-11"
          >
            注册并登录
          </a-button>
        </a-form>

        <div class="mt-4 flex items-center justify-between text-sm text-gray-400">
          <span>已有账号？</span>
          <router-link to="/login" class="font-medium text-[#ff6a00]">直接登录</router-link>
        </div>

        <router-link to="/" class="mt-8 block text-center text-xs text-gray-400 hover:text-[#ff6a00]">
          返回首页
        </router-link>
      </div>
    </div>
  </div>
</template>
