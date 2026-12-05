<template>
  <div class="page-container">
    <div v-if="loading" class="card detail-loading">Loading product details...</div>
    <div v-else-if="error" class="alert-error">{{ error }}</div>
    <template v-else-if="product">
      <nav class="breadcrumb">
        <router-link to="/">Home</router-link>
        <span>&gt;</span>
        <router-link to="/categories">Categories</router-link>
        <span>&gt;</span>
        <router-link :to="`/categories/${product.category_id}`">{{ product.category_name }}</router-link>
        <span>&gt;</span>
        <strong>{{ product.name }}</strong>
      </nav>

      <div class="detail-grid card">
        <div class="gallery-col">
          <div class="main-image-box">
            <img :src="product.image_url" :alt="product.name" />
          </div>
          <div class="thumb-row">
            <div class="thumb active">
              <img :src="product.image_url" :alt="product.name" />
            </div>
            <div class="thumb">
              <img :src="product.image_url" :alt="product.name" />
            </div>
          </div>
        </div>

        <div class="info-col">
          <h1>{{ product.subtitle || product.name }}</h1>

          <div class="price-block">
            <span class="detail-price">
              Rs . {{ Number(product.discount_percent > 0 ? product.discounted_price : product.price).toFixed(0) }}
            </span>
            <span v-if="product.discount_percent > 0" class="detail-old-price">
              Rs . {{ Number(product.price).toFixed(0) }}
            </span>
          </div>

          <p class="detail-desc">{{ product.description }}</p>

          <div class="stock-row">
            <span class="stock-pill" :class="product.in_stock ? 'in' : 'out'">
              {{ product.in_stock ? 'In stock' : 'Out of stock' }}
            </span>
            <span v-if="product.in_stock" class="stock-count">{{ product.stock }} available</span>
          </div>

          <div class="qty-section">
            <label>Quantity</label>
            <div class="qty-stepper">
              <button type="button" @click="qty = Math.max(1, qty - 1)">-</button>
              <span>{{ qty }}</span>
              <button type="button" @click="qty = Math.min(product.stock || 1, qty + 1)">+</button>
            </div>
          </div>

          <div class="cta-stack">
            <button
              type="button"
              class="btn-primary full-btn"
              :disabled="!product.in_stock"
              @click="handleAddToCart"
            >
              Add to Cart
            </button>
            <button
              type="button"
              class="btn-outline full-btn"
              :disabled="!product.in_stock"
              @click="handleBuyNow"
            >
              Buy Now
            </button>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../services/api'
import { addToCart } from '../stores/store'

const route = useRoute()
const router = useRouter()
const product = ref(null)
const loading = ref(true)
const error = ref('')
const qty = ref(1)

onMounted(async () => {
  try {
    product.value = await api.getProduct(route.params.id)
  } catch (err) {
    error.value = err.message || 'Product not found.'
  } finally {
    loading.value = false
  }
})

function handleAddToCart() {
  addToCart(product.value, qty.value)
}

function handleBuyNow() {
  if (addToCart(product.value, qty.value)) {
    router.push('/cart')
  }
}
</script>

<style scoped>
.breadcrumb {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  font-size: 0.9rem;
  color: var(--bb-green);
  margin-bottom: 18px;
}

.breadcrumb strong {
  color: var(--bb-text);
}

.detail-loading {
  padding: 40px;
  text-align: center;
}

.detail-grid {
  padding: 28px;
  display: grid;
  grid-template-columns: 1fr 1.1fr;
  gap: 32px;
  align-items: start;
}

.main-image-box {
  background: #ffffff;
  border: 1px solid #eef0f2;
  border-radius: 12px;
  padding: 24px;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 250px;
}

.main-image-box img {
  max-width: 220px;
  max-height: 220px;
}

.thumb-row {
  display: flex;
  gap: 10px;
  margin-top: 12px;
}

.thumb {
  width: 68px;
  height: 68px;
  border: 1.5px solid #e5e7eb;
  border-radius: 8px;
  padding: 6px;
  display: grid;
  place-items: center;
}

.thumb.active {
  border-color: var(--bb-green);
}

.thumb img {
  max-width: 100%;
  max-height: 100%;
}

.info-col h1 {
  margin: 0 0 8px;
  font-size: 1.65rem;
}

.price-block {
  display: flex;
  align-items: baseline;
  gap: 10px;
  margin-bottom: 10px;
}

.detail-price {
  color: var(--bb-green);
  font-size: 1.25rem;
  font-weight: 700;
}

.detail-old-price {
  color: #9ca3af;
  text-decoration: line-through;
}

.detail-desc {
  color: #4b5563;
  line-height: 1.55;
  margin: 0 0 16px;
}

.stock-row {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 18px;
}

.stock-pill {
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 600;
}

.stock-pill.in {
  background: var(--bb-green-soft);
  color: var(--bb-green-dark);
}

.stock-pill.out {
  background: #fee2e2;
  color: #b91c1c;
}

.stock-count {
  color: var(--bb-muted);
  font-size: 0.85rem;
}

.qty-section {
  margin-bottom: 20px;
}

.qty-section label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
}

.qty-stepper {
  display: inline-flex;
  align-items: center;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  overflow: hidden;
}

.qty-stepper button {
  width: 36px;
  height: 36px;
  border: none;
  background: #f9fafb;
  font-size: 1.1rem;
  cursor: pointer;
}

.qty-stepper span {
  min-width: 42px;
  text-align: center;
  font-weight: 600;
}

.cta-stack {
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-width: 320px;
}

.full-btn {
  width: 100%;
  padding: 12px 18px;
}

@media (max-width: 720px) {
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
