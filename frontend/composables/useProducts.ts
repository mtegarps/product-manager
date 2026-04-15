export interface Product {
  id: string
  name: string
  description: string
  price: number
  created_at: string
  updated_at: string
}

export interface ProductMeta {
  total: number
  page: number
  limit: number
  lastPage: number
}

export interface ProductsResponse {
  data: Product[]
  meta: ProductMeta
}

export const useProducts = () => {
  const config = useRuntimeConfig()

  // On server (SSR): use internal Docker URL (e.g. http://backend-api:4000)
  // On client (browser): use public URL (e.g. http://localhost:4000)
  const getBaseUrl = () => {
    if (process.server) {
      return (config.apiInternalUrl as string) || config.public.apiBaseUrl
    }
    return config.public.apiBaseUrl
  }

  const fetchProducts = async (params: {
    page?: number
    limit?: number
    search?: string
  }): Promise<ProductsResponse> => {
    const query: Record<string, string> = {}
    if (params.page)   query.page  = String(params.page)
    if (params.limit)  query.limit = String(params.limit)
    if (params.search) query.search = params.search

    return $fetch<ProductsResponse>(`${getBaseUrl()}/api/products`, { query })
  }

  const createProduct = async (payload: {
    name: string
    description: string
    price: number
  }): Promise<Product> => {
    try {
      return await $fetch<Product>(`${getBaseUrl()}/api/products`, {
        method: 'POST',
        body: payload,
      })
    } catch (err: any) {
      const msg = err?.data?.message
      throw new Error(Array.isArray(msg) ? msg.join(', ') : msg || 'Failed to create product')
    }
  }

  return { fetchProducts, createProduct }
}
