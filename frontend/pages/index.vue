<template>
  <div class="page">
    <header class="header">
      <div class="container header__inner">
        <div class="header__brand">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
            <rect width="28" height="28" rx="8" fill="#2563eb"/>
            <path d="M7 10h14M7 14h10M7 18h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span class="header__title">ProductHub</span>
        </div>
        <button class="btn btn--primary" @click="showAddModal = true">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 3v10M3 8h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Add Product
        </button>
      </div>
    </header>

    <main class="container main">
      <!-- Toolbar -->
      <div class="toolbar">
        <div class="search-wrap">
          <svg class="search-icon" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <circle cx="6.5" cy="6.5" r="4.5" stroke="#9ca3af" stroke-width="1.5"/>
            <path d="M10 10l3 3" stroke="#9ca3af" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          <input
            v-model="searchInput"
            type="text"
            placeholder="Search products..."
            class="search-input"
            @input="onSearch"
          />
          <button v-if="searchInput" class="search-clear" @click="clearSearch">✕</button>
        </div>
        <span class="total-badge" v-if="meta">{{ meta.total }} product{{ meta.total !== 1 ? 's' : '' }}</span>
      </div>

      <!-- Skeleton loader -->
      <div v-if="loading" class="product-grid">
        <div v-for="n in 8" :key="n" class="skeleton-card">
          <div class="skeleton skeleton--title"></div>
          <div class="skeleton skeleton--text"></div>
          <div class="skeleton skeleton--text short"></div>
          <div class="skeleton skeleton--price"></div>
        </div>
      </div>

      <!-- Error -->
      <div v-else-if="error" class="empty-state">
        <div class="empty-state__icon">⚠️</div>
        <p class="empty-state__title">Something went wrong</p>
        <p class="empty-state__sub">{{ error }}</p>
        <button class="btn btn--secondary" @click="load()">Try again</button>
      </div>

      <!-- Empty state -->
      <div v-else-if="products.length === 0" class="empty-state">
        <div class="empty-state__icon">
          <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
            <rect width="56" height="56" rx="16" fill="#eff6ff"/>
            <path d="M16 22h24M16 30h18M16 38h20" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>
        <p class="empty-state__title">{{ searchInput ? 'No results found' : 'No products yet' }}</p>
        <p class="empty-state__sub">{{ searchInput ? `No products match "${searchInput}"` : 'Get started by adding your first product.' }}</p>
        <button v-if="!searchInput" class="btn btn--primary" @click="showAddModal = true">Add Product</button>
        <button v-else class="btn btn--secondary" @click="clearSearch">Clear search</button>
      </div>

      <!-- Product grid -->
      <div v-else class="product-grid">
        <div
          v-for="product in products"
          :key="product.id"
          class="product-card"
          @click="openDetail(product)"
        >
          <div class="product-card__badge">{{ getCategoryLabel(product.price) }}</div>
          <h3 class="product-card__name">{{ product.name }}</h3>
          <p class="product-card__desc">{{ product.description }}</p>
          <div class="product-card__footer">
            <span class="product-card__price">{{ formatPrice(product.price) }}</span>
            <span class="product-card__cta">View →</span>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="meta && meta.lastPage > 1" class="pagination">
        <button class="page-btn" :disabled="meta.page <= 1" @click="goToPage(1)">«</button>
        <button class="page-btn" :disabled="meta.page <= 1" @click="goToPage(meta.page - 1)">‹ Prev</button>

        <div class="page-numbers">
          <button
            v-for="p in visiblePages"
            :key="p"
            class="page-btn"
            :class="{ 'page-btn--active': p === meta.page, 'page-btn--ellipsis': p === '...' }"
            :disabled="p === '...'"
            @click="p !== '...' && goToPage(+p)"
          >{{ p }}</button>
        </div>

        <button class="page-btn" :disabled="meta.page >= meta.lastPage" @click="goToPage(meta.page + 1)">Next ›</button>
        <button class="page-btn" :disabled="meta.page >= meta.lastPage" @click="goToPage(meta.lastPage)">»</button>
      </div>
    </main>

    <AddProductModal
      :show="showAddModal"
      @close="showAddModal = false"
      @created="onProductCreated"
    />

    <ProductDetailModal
      :product="selectedProduct"
      @close="selectedProduct = null"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useProducts, type Product, type ProductMeta } from '~/composables/useProducts'

const { fetchProducts } = useProducts()

const products    = ref<Product[]>([])
const meta        = ref<ProductMeta | null>(null)
const loading     = ref(false)
const error       = ref('')
const searchInput = ref('')
const showAddModal    = ref(false)
const selectedProduct = ref<Product | null>(null)

let searchTimeout: ReturnType<typeof setTimeout>

const formatPrice = (price: number) =>
  new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price)

const getCategoryLabel = (price: number) => {
  if (price >= 1_000_000) return 'Premium'
  if (price >= 100_000)   return 'Standard'
  return 'Budget'
}

const visiblePages = computed(() => {
  if (!meta.value) return []
  const { page, lastPage } = meta.value
  const pages: (number | string)[] = []
  if (lastPage <= 7) {
    for (let i = 1; i <= lastPage; i++) pages.push(i)
    return pages
  }
  pages.push(1)
  if (page > 3) pages.push('...')
  for (let i = Math.max(2, page - 1); i <= Math.min(lastPage - 1, page + 1); i++) pages.push(i)
  if (page < lastPage - 2) pages.push('...')
  pages.push(lastPage)
  return pages
})

const load = async (page = 1, search = '') => {
  loading.value = true
  error.value = ''
  try {
    const res = await fetchProducts({ page, limit: 12, search })
    products.value = res.data
    meta.value = res.meta
  } catch (e: any) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

const onSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => load(1, searchInput.value), 400)
}

const clearSearch = () => {
  searchInput.value = ''
  load(1, '')
}

const goToPage   = (page: number) => load(page, searchInput.value)
const openDetail = (product: Product) => { selectedProduct.value = product }
const onProductCreated = () => { showAddModal.value = false; load(1, searchInput.value) }

onMounted(() => load())
useSeoMeta({ title: 'ProductHub', description: 'Manage your product catalog' })
</script>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: -apple-system, BlinkMacSystemFont, 'Inter', 'Segoe UI', Roboto, sans-serif;
  background: #f1f5f9;
  color: #0f172a;
  -webkit-font-smoothing: antialiased;
}
.container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
</style>

<style scoped>
/* ── Header ── */
.header {
  background: #fff;
  border-bottom: 1px solid #e2e8f0;
  position: sticky; top: 0; z-index: 50;
}
.header__inner {
  display: flex; align-items: center; justify-content: space-between;
  height: 60px;
}
.header__brand { display: flex; align-items: center; gap: 10px; }
.header__title { font-size: 1.1rem; font-weight: 700; color: #0f172a; letter-spacing: -0.01em; }

/* ── Buttons ── */
.btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 9px 18px; border-radius: 8px;
  font-size: 0.875rem; font-weight: 500;
  cursor: pointer; border: none; transition: all 0.15s;
}
.btn--primary { background: #2563eb; color: #fff; }
.btn--primary:hover { background: #1d4ed8; }
.btn--secondary { background: #f1f5f9; color: #475569; }
.btn--secondary:hover { background: #e2e8f0; }

/* ── Main ── */
.main { padding: 28px 24px 60px; }

/* ── Toolbar ── */
.toolbar {
  display: flex; align-items: center; gap: 14px;
  margin-bottom: 24px; flex-wrap: wrap;
}
.search-wrap {
  position: relative; flex: 1; max-width: 440px;
}
.search-icon {
  position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
  pointer-events: none;
}
.search-input {
  width: 100%; padding: 10px 36px 10px 38px;
  border: 1px solid #e2e8f0; border-radius: 10px;
  font-size: 0.9rem; background: #fff; outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.search-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
.search-clear {
  position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 0.8rem;
  padding: 2px 4px; border-radius: 4px;
}
.search-clear:hover { color: #64748b; }
.total-badge {
  font-size: 0.8rem; color: #64748b;
  background: #fff; border: 1px solid #e2e8f0;
  padding: 6px 12px; border-radius: 20px; white-space: nowrap;
}

/* ── Product Grid ── */
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 18px;
}

/* ── Product Card ── */
.product-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 20px;
  cursor: pointer;
  transition: box-shadow 0.18s, transform 0.18s, border-color 0.18s;
  display: flex; flex-direction: column; gap: 8px;
}
.product-card:hover {
  box-shadow: 0 8px 24px rgba(15,23,42,0.09);
  transform: translateY(-3px);
  border-color: #bfdbfe;
}
.product-card__badge {
  display: inline-block; width: fit-content;
  font-size: 0.7rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;
  padding: 3px 9px; border-radius: 20px;
  background: #eff6ff; color: #2563eb;
  margin-bottom: 4px;
}
.product-card__name {
  font-size: 1rem; font-weight: 600; color: #0f172a; line-height: 1.4;
  display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;
}
.product-card__desc {
  font-size: 0.85rem; color: #64748b; line-height: 1.55; flex: 1;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.product-card__footer {
  display: flex; align-items: center; justify-content: space-between;
  margin-top: 8px; padding-top: 14px; border-top: 1px solid #f1f5f9;
}
.product-card__price { font-size: 1rem; font-weight: 700; color: #2563eb; }
.product-card__cta { font-size: 0.8rem; color: #94a3b8; transition: color 0.15s; }
.product-card:hover .product-card__cta { color: #2563eb; }

/* ── Skeleton ── */
.skeleton-card {
  background: #fff; border: 1px solid #e2e8f0;
  border-radius: 14px; padding: 20px;
  display: flex; flex-direction: column; gap: 10px;
}
.skeleton {
  border-radius: 6px; background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s infinite;
}
.skeleton--title  { height: 18px; width: 70%; }
.skeleton--text   { height: 13px; width: 100%; }
.skeleton--text.short { width: 60%; }
.skeleton--price  { height: 20px; width: 40%; margin-top: 8px; }
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

/* ── Empty state ── */
.empty-state {
  display: flex; flex-direction: column; align-items: center;
  justify-content: center; gap: 12px;
  padding: 80px 20px; text-align: center;
}
.empty-state__icon { margin-bottom: 4px; }
.empty-state__title { font-size: 1.05rem; font-weight: 600; color: #0f172a; }
.empty-state__sub { font-size: 0.875rem; color: #64748b; max-width: 320px; }

/* ── Pagination ── */
.pagination {
  display: flex; align-items: center; justify-content: center;
  gap: 6px; margin-top: 36px; flex-wrap: wrap;
}
.page-numbers { display: flex; gap: 6px; }
.page-btn {
  min-width: 36px; height: 36px; padding: 0 10px;
  border: 1px solid #e2e8f0; border-radius: 8px;
  background: #fff; font-size: 0.875rem; color: #475569;
  cursor: pointer; transition: all 0.15s;
  display: inline-flex; align-items: center; justify-content: center;
}
.page-btn:hover:not(:disabled):not(.page-btn--active) { background: #f8fafc; border-color: #cbd5e1; }
.page-btn:disabled { opacity: 0.35; cursor: not-allowed; }
.page-btn--active { background: #2563eb; color: #fff; border-color: #2563eb; font-weight: 600; }
.page-btn--ellipsis { border: none; background: none; cursor: default; }

@media (max-width: 640px) {
  .main { padding: 20px 0 40px; }
  .toolbar { flex-direction: column; align-items: stretch; }
  .search-wrap { max-width: 100%; }
}
</style>
