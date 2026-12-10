export interface CategoryChild {
  id: number
  name: string
  image: string
}

export interface CategoryItem {
  id: number
  name: string
  image: string
  allchildren: CategoryChild[]
}
