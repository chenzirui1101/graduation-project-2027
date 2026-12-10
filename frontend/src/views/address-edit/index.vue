<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { message } from 'antdv-next'
import { ArrowLeftOutlined, DeleteOutlined, SaveOutlined } from '@antdv-next/icons'
import { deleteAddress, getAddressDetail, saveAddress } from '@/api/address'
import { areaOptions, defaultAreaValue } from './data'

const props = defineProps<{
  id?: string
}>()

const route = useRoute()
const router = useRouter()

const formRef = ref()
const loading = ref(false)
const saving = ref(false)

const form = reactive({
  id: undefined as number | undefined,
  name: '',
  tel: '',
  area: [...defaultAreaValue] as string[],
  detail: '',
  is_default: true,
})

const rules = {
  name: [{ required: true, message: '请输入收货人姓名', trigger: 'blur' }],
  tel: [
    { required: true, message: '请输入联系电话', trigger: 'blur' },
    { pattern: /^1[3-9]\d{9}$/, message: '请输入正确的 11 位手机号', trigger: 'blur' },
  ],
  area: [{ required: true, type: 'array', message: '请选择省 / 市 / 区', trigger: 'change' }],
  detail: [{ required: true, message: '请输入详细地址', trigger: 'blur' }],
}

function backToAddress() {
  router.replace({
    name: 'address',
    query: route.query.select === '1' ? { select: '1' } : {},
  })
}

async function loadAddress() {
  if (!props.id) {
    return
  }

  loading.value = true
  try {
    const data = await getAddressDetail(props.id)
    if (!data) {
      message.error('地址不存在或无权访问')
      backToAddress()
      return
    }

    form.id = Number(data.id)
    form.name = data.name
    form.tel = data.tel
    form.area = data.area ? data.area.split('-') : [...defaultAreaValue]
    form.detail = data.detail
    form.is_default = Boolean(data.is_default)
  } catch {
    backToAddress()
  } finally {
    loading.value = false
  }
}

async function onSave() {
  try {
    await formRef.value?.validate()
  } catch {
    return
  }

  if (!Array.isArray(form.area) || form.area.length < 3) {
    message.warning('请选择完整的省 / 市 / 区')
    return
  }

  saving.value = true
  try {
    const id = await saveAddress({
      id: form.id,
      name: form.name.trim(),
      tel: form.tel.trim(),
      area: form.area.join('-'),
      detail: form.detail.trim(),
      is_default: form.is_default,
    })

    if (id) {
      message.success('保存成功')
      backToAddress()
    }
  } finally {
    saving.value = false
  }
}

async function onDelete() {
  if (!form.id) {
    return
  }

  const result = await deleteAddress(form.id)
  if (result) {
    message.success('删除成功')
    backToAddress()
  }
}

onMounted(loadAddress)
</script>

<template>
  <div class="page-container py-5">
    <a-breadcrumb class="mb-4">
      <a-breadcrumb-item>
        <router-link to="/">首页</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>
        <router-link to="/user">个人中心</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>
        <router-link to="/user/address">收货地址</router-link>
      </a-breadcrumb-item>
      <a-breadcrumb-item>{{ props.id ? '编辑地址' : '新增地址' }}</a-breadcrumb-item>
    </a-breadcrumb>

    <section class="rounded-xl bg-white p-6 shadow-sm">
      <div class="mb-6 flex items-center justify-between border-b border-gray-100 pb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">
            {{ props.id ? '编辑收货地址' : '新增收货地址' }}
          </h1>
          <p class="mt-1 text-xs text-gray-400">请填写真实有效的收货信息，以便商品顺利送达</p>
        </div>
        <a-button @click="backToAddress">
          <template #icon>
            <ArrowLeftOutlined />
          </template>
          返回地址列表
        </a-button>
      </div>

      <div v-if="loading" class="py-6">
        <a-skeleton active :paragraph="{ rows: 6 }" />
      </div>

      <a-form
        v-else
        ref="formRef"
        :model="form"
        :rules="rules"
        layout="vertical"
        class="max-w-2xl"
        @finish="onSave"
      >
        <a-form-item label="收货人" name="name">
          <a-input v-model:value="form.name" placeholder="请输入收货人姓名" allow-clear />
        </a-form-item>

        <a-form-item label="联系电话" name="tel">
          <a-input v-model:value="form.tel" placeholder="请输入 11 位手机号" allow-clear />
        </a-form-item>

        <a-form-item label="所在地区" name="area">
          <a-cascader
            v-model:value="form.area"
            :options="areaOptions"
            placeholder="请选择省 / 市 / 区"
            class="w-full"
          />
        </a-form-item>

        <a-form-item label="详细地址" name="detail">
          <a-textarea
            v-model:value="form.detail"
            :rows="3"
            placeholder="街道、门牌号、小区、楼栋等"
            :maxlength="255"
            show-count
          />
        </a-form-item>

        <a-form-item name="is_default">
          <div class="flex items-center gap-3">
            <a-switch v-model:checked="form.is_default" />
            <span class="text-sm text-gray-600">设为默认收货地址</span>
          </div>
        </a-form-item>

        <a-form-item>
          <div class="flex gap-3">
            <a-button type="primary" html-type="submit" :loading="saving" class="min-w-[140px]">
              <template #icon>
                <SaveOutlined />
              </template>
              保存地址
            </a-button>
            <a-button @click="backToAddress">取消</a-button>
            <a-popconfirm
              v-if="form.id"
              title="确定删除该地址吗？"
              ok-text="删除"
              cancel-text="取消"
              @confirm="onDelete"
            >
              <a-button danger>
                <template #icon>
                  <DeleteOutlined />
                </template>
                删除地址
              </a-button>
            </a-popconfirm>
          </div>
        </a-form-item>
      </a-form>
    </section>
  </div>
</template>
