export interface GoodsItem {
  id: number
  category_id?: number
  name: string
  image: string
  price: number
  num: number
  sales?: number
}

export interface GoodsAlbum {
  id: number
  img: string
}

export interface GoodsDetail extends GoodsItem {
  content: string
  album: GoodsAlbum[]
}

export interface GoodsListParams {
  category_id?: number | string
  last_id?: number | string
  keyword?: string
}
