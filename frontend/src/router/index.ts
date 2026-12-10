import { createRouter, createWebHistory } from 'vue-router'
import { useTokenStore } from '@/stores/token'

const routes = [
  {
    path: '/',
    component: () => import('@/components/layout/DefaultLayout.vue'),
    children: [
      {
        path: '',
        name: 'home',
        component: () => import('@/views/home/index.vue'),
        meta: { title: '首页' },
      },
      {
        path: 'category',
        name: 'category',
        component: () => import('@/views/category/index.vue'),
        meta: { title: '商品分类' },
      },
      {
        path: 'message',
        name: 'message',
        component: () => import('@/views/message/index.vue'),
        meta: { title: '消息' },
      },
      {
        path: 'goodslist/:category_id?',
        name: 'goodslist',
        component: () => import('@/views/goods-list/index.vue'),
        props: true,
        meta: { title: '商品列表' },
      },
      {
        path: 'goodsinfo/:id',
        name: 'goodsinfo',
        component: () => import('@/views/goods-detail/index.vue'),
        props: true,
        meta: { title: '商品详情' },
      },
      {
        path: 'cart',
        name: 'cart',
        component: () => import('@/views/cart/index.vue'),
        meta: { title: '购物车' },
      },
      {
        path: 'user',
        name: 'user',
        component: () => import('@/views/user/index.vue'),
        meta: { title: '个人中心', requiresAuth: true },
      },
      {
        path: 'user/address',
        name: 'address',
        component: () => import('@/views/address/index.vue'),
        meta: { title: '收货地址', requiresAuth: true },
      },
      {
        path: 'user/address/add',
        name: 'address_add',
        component: () => import('@/views/address-edit/index.vue'),
        meta: { title: '新增收货地址', requiresAuth: true },
      },
      {
        path: 'user/address/edit/:id',
        name: 'address_edit',
        component: () => import('@/views/address-edit/index.vue'),
        props: true,
        meta: { title: '编辑收货地址', requiresAuth: true },
      },
      {
        path: 'order/create',
        name: 'order_create',
        component: () => import('@/views/order-create/index.vue'),
        meta: { title: '确认订单', requiresAuth: true },
      },
      {
        path: 'order/list',
        name: 'order_list',
        component: () => import('@/views/order-list/index.vue'),
        meta: { title: '我的订单', requiresAuth: true },
      },
      {
        path: 'order/show/:id',
        name: 'order_show',
        component: () => import('@/views/order-detail/index.vue'),
        props: true,
        meta: { title: '订单详情', requiresAuth: true },
      },
    ],
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/login/index.vue'),
    meta: { title: '登录' },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/views/register/index.vue'),
    meta: { title: '注册' },
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 }
  },
})

router.beforeEach((to) => {
  const title = (to.meta?.title as string) || '首页'
  document.title = `${title} - 微商城`

  const tokenStore = useTokenStore()

  if (to.meta?.requiresAuth && !tokenStore.token) {
    return {
      name: 'login',
      query: { redirect: to.fullPath },
    }
  }

  if ((to.name === 'login' || to.name === 'register') && tokenStore.token) {
    return { name: 'user' }
  }

  return true
})

export default router
