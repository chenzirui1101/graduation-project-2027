export interface OrderGoodsItem {
  id: number
  goods_id: number
  count: number
  price: number
  goods_goods: {
    id: number
    name: string
    image: string
    price: number
  }
}

export interface OrderItem {
  id: number
  order_no: string
  price: number
  note: string
  is_pay: boolean
  is_cancel: boolean
  status_text: string
  address_name: string
  address_tel: string
  address_area: string
  address_detail: string
  created_at: string
  updated_at: string
  user_order_goods: OrderGoodsItem[]
}

export interface OrderCreateParams {
  address: number
  goods: Array<{ id: number; count: number }>
  note?: string
}
