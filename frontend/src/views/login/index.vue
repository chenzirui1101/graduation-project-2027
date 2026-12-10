<script setup lang="ts">
import { LockOutlined, UserOutlined } from '@antdv-next/icons'
import { reactive } from 'vue'
import { message } from 'antdv-next'

const [messageApi, ContextHolder] = message.useMessage()
//直接模拟登录成功
function info() {
    if (!model.username || !model.password) {
        messageApi.error('请输入用户名和密码')
        return
    }else{
        messageApi.info('狗熊岭欢迎您')
    }
}

const model = reactive({
  username: '',
  password: '',
  remember: true,
})

function handleFinish(values: any) {
  console.log('Received values of form: ', values)
}
</script>

<template>
  <a-form name="login" :model="model" style="max-width: 360px" @finish="handleFinish">
    <a-form-item
      name="username"
      :rules="[{ required: true, message: 'Please input your Username!' }]"
    >
      <a-input v-model:value="model.username" placeholder="请输入用户名">
        <template #prefix>
          <UserOutlined />
        </template>
      </a-input>
    </a-form-item>
    <a-form-item
      name="password"
      :rules="[{ required: true, message: 'Please input your Password!' }]"
    >
      <a-input v-model:value="model.password" type="password" placeholder="请输入密码">
        <template #prefix>
          <LockOutlined />
        </template>
      </a-input>
    </a-form-item>
    <a-form-item>
      <a-flex justify="space-between" align="center">
        <a-form-item name="remember" no-style>
          <a-checkbox v-model:checked="model.remember">
            记住我
          </a-checkbox>
        </a-form-item>
        <a href="">
          忘记密码
        </a>
      </a-flex>
    </a-form-item>

    <a-form-item>
      <ContextHolder />
      <a-button type="primary" @click="info">
        登录
      </a-button>
      或 <a href="">注册</a>
    </a-form-item>
  </a-form>
</template>