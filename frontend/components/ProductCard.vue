<template>
  <div class="product-card" @click="$emit('click', product)">
    <div class="product-card__badge">{{ badge }}</div>
    <h3 class="product-card__name">{{ product.name }}</h3>
    <p class="product-card__desc">{{ product.description }}</p>
    <div class="product-card__footer">
      <span class="product-card__price">{{ formatPrice(product.price) }}</span>
      <span class="product-card__cta">View →</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { Product } from '~/composables/useProducts'

const props = defineProps<{ product: Product }>()
defineEmits<{ (e: 'click', p: Product): void }>()

const badge = computed(() => {
  if (props.product.price >= 1_000_000) return 'Premium'
  if (props.product.price >= 100_000)   return 'Standard'
  return 'Budget'
})

const formatPrice = (p: number) =>
  new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(p)
</script>

<style scoped>
.product-card {
  background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
  padding: 20px; cursor: pointer;
  transition: box-shadow 0.18s, transform 0.18s, border-color 0.18s;
  display: flex; flex-direction: column; gap: 8px;
}
.product-card:hover { box-shadow: 0 8px 24px rgba(15,23,42,0.09); transform: translateY(-3px); border-color: #bfdbfe; }
.product-card__badge {
  display: inline-block; width: fit-content;
  font-size: 0.7rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;
  padding: 3px 9px; border-radius: 20px; background: #eff6ff; color: #2563eb; margin-bottom: 4px;
}
.product-card__name {
  font-size: 1rem; font-weight: 600; color: #0f172a;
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
</style>
