<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-if="show" class="overlay" @click.self="$emit('close')">
        <div class="modal" role="dialog" aria-modal="true">

          <div class="modal__header">
            <div class="modal__header-left">
              <div class="modal__icon">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                  <path d="M9 3v12M3 9h12" stroke="#2563eb" stroke-width="2" stroke-linecap="round"/>
                </svg>
              </div>
              <h2 class="modal__title">Add New Product</h2>
            </div>
            <button class="modal__close" @click="$emit('close')" aria-label="Close">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M3 3l10 10M13 3L3 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </button>
          </div>

          <div class="modal__body">
            <div class="field">
              <label class="field__label">Product Name <span class="required">*</span></label>
              <input
                v-model="form.name"
                type="text"
                class="field__input"
                :class="{ 'field__input--error': errors.name }"
                placeholder="e.g. Wireless Headphones"
                @blur="validateField('name')"
              />
              <span v-if="errors.name" class="field__error">{{ errors.name }}</span>
            </div>

            <div class="field">
              <label class="field__label">Description <span class="required">*</span></label>
              <textarea
                v-model="form.description"
                class="field__input field__textarea"
                :class="{ 'field__input--error': errors.description }"
                rows="3"
                placeholder="Describe the product..."
                @blur="validateField('description')"
              ></textarea>
              <span v-if="errors.description" class="field__error">{{ errors.description }}</span>
            </div>

            <div class="field">
              <label class="field__label">Price (IDR) <span class="required">*</span></label>
              <div class="field__prefix-wrap">
                <span class="field__prefix">Rp</span>
                <input
                  v-model.number="form.price"
                  type="number"
                  class="field__input field__input--prefixed"
                  :class="{ 'field__input--error': errors.price }"
                  min="0"
                  step="1000"
                  placeholder="0"
                  @blur="validateField('price')"
                />
              </div>
              <span v-if="errors.price" class="field__error">{{ errors.price }}</span>
            </div>
          </div>

          <div class="modal__footer">
            <button class="btn btn--ghost" @click="$emit('close')" :disabled="loading">Cancel</button>
            <button class="btn btn--primary" :disabled="loading" @click="submit">
              <span v-if="loading" class="spinner"></span>
              <span>{{ loading ? 'Saving...' : 'Save Product' }}</span>
            </button>
          </div>

        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue'
import { useProducts } from '~/composables/useProducts'

const props = defineProps<{ show: boolean }>()
const emit  = defineEmits<{ (e: 'close'): void; (e: 'created'): void }>()

const { createProduct } = useProducts()
const loading = ref(false)

const form   = reactive({ name: '', description: '', price: 0 })
const errors = reactive({ name: '', description: '', price: '' })

watch(() => props.show, (v) => {
  if (v) { form.name = ''; form.description = ''; form.price = 0; errors.name = ''; errors.description = ''; errors.price = '' }
})

const validateField = (field: 'name' | 'description' | 'price') => {
  if (field === 'name')        errors.name        = form.name.trim().length < 2  ? 'Must be at least 2 characters' : ''
  if (field === 'description') errors.description = form.description.trim().length < 5 ? 'Must be at least 5 characters' : ''
  if (field === 'price')       errors.price       = form.price <= 0 ? 'Price must be greater than 0' : ''
}

const validate = () => {
  validateField('name'); validateField('description'); validateField('price')
  return !errors.name && !errors.description && !errors.price
}

const submit = async () => {
  if (!validate()) return
  loading.value = true
  try {
    await createProduct({ name: form.name, description: form.description, price: form.price })
    emit('created')
  } catch (e: any) {
    errors.name = e.message
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.overlay {
  position: fixed; inset: 0;
  background: rgba(15,23,42,0.5);
  display: flex; align-items: center; justify-content: center;
  z-index: 999; padding: 20px;
}
.modal {
  background: #fff; border-radius: 16px;
  width: 100%; max-width: 500px;
  box-shadow: 0 24px 64px rgba(15,23,42,0.22);
}
.modal__header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 20px 24px 16px; border-bottom: 1px solid #f1f5f9;
}
.modal__header-left { display: flex; align-items: center; gap: 10px; }
.modal__icon {
  width: 36px; height: 36px; border-radius: 9px; background: #eff6ff;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.modal__title { font-size: 1rem; font-weight: 600; color: #0f172a; }
.modal__close {
  width: 32px; height: 32px; border-radius: 8px;
  background: none; border: none; cursor: pointer;
  color: #94a3b8; display: flex; align-items: center; justify-content: center;
  transition: background 0.15s, color 0.15s;
}
.modal__close:hover { background: #f1f5f9; color: #475569; }
.modal__body { padding: 20px 24px; display: flex; flex-direction: column; gap: 16px; }
.modal__footer {
  padding: 16px 24px 20px; display: flex; justify-content: flex-end; gap: 10px;
  border-top: 1px solid #f1f5f9;
}

.field { display: flex; flex-direction: column; gap: 6px; }
.field__label { font-size: 0.825rem; font-weight: 500; color: #374151; }
.required { color: #ef4444; }
.field__input {
  padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 9px;
  font-size: 0.9rem; color: #0f172a; outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.field__input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
.field__input--error { border-color: #ef4444; }
.field__input--error:focus { box-shadow: 0 0 0 3px rgba(239,68,68,0.12); }
.field__textarea { resize: vertical; min-height: 80px; font-family: inherit; }
.field__prefix-wrap { position: relative; }
.field__prefix {
  position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
  font-size: 0.875rem; font-weight: 500; color: #64748b; pointer-events: none;
}
.field__input--prefixed { padding-left: 36px; }
.field__error { font-size: 0.78rem; color: #ef4444; }

.btn {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 9px 20px; border-radius: 9px;
  font-size: 0.875rem; font-weight: 500; cursor: pointer; border: none;
  transition: all 0.15s;
}
.btn--ghost { background: #f8fafc; color: #475569; }
.btn--ghost:hover { background: #f1f5f9; }
.btn--primary { background: #2563eb; color: #fff; }
.btn--primary:hover { background: #1d4ed8; }
.btn--primary:disabled { opacity: 0.65; cursor: not-allowed; }

.spinner {
  width: 14px; height: 14px; border-radius: 50%;
  border: 2px solid rgba(255,255,255,0.35);
  border-top-color: #fff;
  animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.modal-enter-active, .modal-leave-active { transition: opacity 0.2s; }
.modal-enter-active .modal, .modal-leave-active .modal { transition: transform 0.2s; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-from .modal { transform: scale(0.96) translateY(8px); }
.modal-leave-to .modal { transform: scale(0.96) translateY(8px); }
</style>
