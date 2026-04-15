<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-if="product" class="overlay" @click.self="$emit('close')">
        <div class="modal" role="dialog" aria-modal="true">

          <div class="modal__header">
            <div class="modal__header-left">
              <div class="modal__icon">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                  <rect x="2" y="2" width="14" height="14" rx="3" stroke="#2563eb" stroke-width="1.8"/>
                  <path d="M5 6h8M5 9h6M5 12h7" stroke="#2563eb" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
              </div>
              <h2 class="modal__title">Product Detail</h2>
            </div>
            <button class="modal__close" @click="$emit('close')" aria-label="Close">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M3 3l10 10M13 3L3 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </button>
          </div>

          <div class="modal__body">
            <div class="product-hero">
              <div class="product-hero__avatar">{{ product.name[0].toUpperCase() }}</div>
              <div class="product-hero__info">
                <h3 class="product-hero__name">{{ product.name }}</h3>
                <span class="price-tag">{{ formatPrice(product.price) }}</span>
              </div>
            </div>

            <div class="divider"></div>

            <div class="detail-section">
              <span class="detail-section__label">Description</span>
              <p class="detail-section__value">{{ product.description }}</p>
            </div>

            <div class="meta-grid">
              <div class="meta-item">
                <span class="meta-item__label">Product ID</span>
                <span class="meta-item__value mono">{{ product.id.substring(0, 8) }}…</span>
              </div>
              <div class="meta-item">
                <span class="meta-item__label">Added</span>
                <span class="meta-item__value">{{ formatDate(product.created_at) }}</span>
              </div>
              <div class="meta-item">
                <span class="meta-item__label">Last Updated</span>
                <span class="meta-item__value">{{ formatDate(product.updated_at) }}</span>
              </div>
              <div class="meta-item">
                <span class="meta-item__label">Tier</span>
                <span class="meta-item__value">
                  <span class="tier-badge">{{ getTier(product.price) }}</span>
                </span>
              </div>
            </div>
          </div>

          <div class="modal__footer">
            <button class="btn" @click="$emit('close')">Close</button>
          </div>

        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import type { Product } from '~/composables/useProducts'

defineProps<{ product: Product | null }>()
defineEmits<{ (e: 'close'): void }>()

const formatPrice = (p: number) =>
  new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(p)

const formatDate = (d: string) =>
  new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }).format(new Date(d))

const getTier = (p: number) => p >= 1_000_000 ? 'Premium' : p >= 100_000 ? 'Standard' : 'Budget'
</script>

<style scoped>
.overlay {
  position: fixed; inset: 0; background: rgba(15,23,42,0.5);
  display: flex; align-items: center; justify-content: center;
  z-index: 999; padding: 20px;
}
.modal {
  background: #fff; border-radius: 16px;
  width: 100%; max-width: 480px;
  box-shadow: 0 24px 64px rgba(15,23,42,0.22);
}
.modal__header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 20px 24px 16px; border-bottom: 1px solid #f1f5f9;
}
.modal__header-left { display: flex; align-items: center; gap: 10px; }
.modal__icon {
  width: 36px; height: 36px; border-radius: 9px; background: #eff6ff;
  display: flex; align-items: center; justify-content: center;
}
.modal__title { font-size: 1rem; font-weight: 600; color: #0f172a; }
.modal__close {
  width: 32px; height: 32px; border-radius: 8px;
  background: none; border: none; cursor: pointer; color: #94a3b8;
  display: flex; align-items: center; justify-content: center;
  transition: background 0.15s, color 0.15s;
}
.modal__close:hover { background: #f1f5f9; color: #475569; }
.modal__body { padding: 20px 24px; display: flex; flex-direction: column; gap: 18px; }
.modal__footer { padding: 14px 24px 20px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; }

.product-hero { display: flex; align-items: center; gap: 14px; }
.product-hero__avatar {
  width: 52px; height: 52px; border-radius: 14px;
  background: linear-gradient(135deg, #2563eb, #7c3aed);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.4rem; font-weight: 700; color: #fff; flex-shrink: 0;
}
.product-hero__info { display: flex; flex-direction: column; gap: 4px; }
.product-hero__name { font-size: 1.05rem; font-weight: 600; color: #0f172a; line-height: 1.3; }
.price-tag {
  display: inline-block; width: fit-content;
  font-size: 0.95rem; font-weight: 700; color: #2563eb;
  background: #eff6ff; padding: 3px 10px; border-radius: 20px;
}
.divider { height: 1px; background: #f1f5f9; }

.detail-section__label {
  display: block; font-size: 0.75rem; font-weight: 600;
  text-transform: uppercase; letter-spacing: 0.06em;
  color: #94a3b8; margin-bottom: 6px;
}
.detail-section__value { font-size: 0.9rem; color: #334155; line-height: 1.6; }

.meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.meta-item { display: flex; flex-direction: column; gap: 3px; }
.meta-item__label { font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: #94a3b8; }
.meta-item__value { font-size: 0.875rem; color: #334155; }
.mono { font-family: 'SF Mono', 'Fira Code', monospace; font-size: 0.8rem; }
.tier-badge {
  display: inline-block; font-size: 0.72rem; font-weight: 600;
  padding: 2px 9px; border-radius: 20px;
  background: #eff6ff; color: #2563eb;
}

.btn {
  padding: 9px 20px; border-radius: 9px; border: none;
  background: #f1f5f9; color: #475569;
  font-size: 0.875rem; font-weight: 500; cursor: pointer;
  transition: background 0.15s;
}
.btn:hover { background: #e2e8f0; }

.modal-enter-active, .modal-leave-active { transition: opacity 0.2s; }
.modal-enter-active .modal, .modal-leave-active .modal { transition: transform 0.2s; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-from .modal, .modal-leave-to .modal { transform: scale(0.96) translateY(8px); }
</style>
