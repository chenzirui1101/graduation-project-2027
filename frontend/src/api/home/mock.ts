import type { BannerItem } from './model'

const banners: BannerItem[] = [
  { id: 1, title: '微商城 · 好物狂欢季', image: '/images/banner1.jpg' },
  { id: 2, title: '新品上市 · 抢先体验', image: '/images/banner2.jpg' },
  { id: 3, title: '品质生活 · 精选推荐', image: '/images/new1.jpg' },
]

export function mockGetImglist(): Promise<BannerItem[]> {
  return new Promise((resolve) => {
    setTimeout(() => resolve(banners), 200)
  })
}
