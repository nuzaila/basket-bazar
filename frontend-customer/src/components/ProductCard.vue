<template>
  <article class="p-card">
    <span v-if="product.discount_percent > 0" class="p-badge">
      {{ Math.round(product.discount_percent) }}%
    </span>
    <router-link :to="`/product/${product.id}`" class="p-img-wrap">
      <img :src="product.image_url" :alt="product.name" class="p-img" />
    </router-link>
    <div class="p-body">
      <router-link :to="`/product/${product.id}`" class="p-name">{{ product.name }}</router-link>
      <div class="p-price-row">
        <span class="p-price">Rs {{ formatPrice(displayPrice) }}</span>
        <span v-if="product.discount_percent > 0" class="p-old-price">
          Rs {{ formatPrice(product.price) }}
        </span>
      </div>
      <button
        type="button"
        class="btn-primary p-add-btn"
        :disabled="!product.in_stock"
        @click="onAdd"
      >
        {{ product.in_stock ? 'Add Cart' : 'Out of Stock' }}
      </button>
    </div>
  </article>
</template>

<script setup>
import { computed } from 'vue'
import { addToCart } from '../stores/store'

const props = defineProps({
  product: { type: Object, required: true },
})

const displayPrice = computed(() =>
  props.product.discount_percent > 0 ? props.product.discounted_price : props.product.price
)

function formatPrice(val) {
  return Number(val).toFixed(0)
}

function onAdd() {
  addToCart(props.product, 1)
}
</script>

<style scoped>
.p-card {
  position: relative;
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  transition: box-shadow 0.15s ease, transform 0.15s ease;
}

.p-card:hover {
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
  transform: translateY(-2px);
}

.p-badge {
  position: absolute;
  top: 8px;
  left: 8px;
  background: var(--bb-orange);
  color: #ffffff;
  font-size: 0.74rem;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 999px;
}

.p-img-wrap {
  width: 100%;
  height: 125px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 8px;
}

.p-img {
  max-width: 118px;
  max-height: 112px;
  object-fit: contain;
}

.p-body {
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
}

.p-name {
  font-weight: 600;
  font-size: 0.98rem;
  color: #111827;
}

.p-price-row {
  display: flex;
  align-items: baseline;
  gap: 6px;
}

.p-price {
  color: var(--bb-green);
  font-weight: 700;
  font-size: 0.94rem;
}

.p-old-price {
  color: #9ca3af;
  text-decoration: line-through;
  font-size: 0.82rem;
}

.p-add-btn {
  margin-top: 4px;
  width: 100%;
  max-width: 132px;
  padding: 7px 12px;
  font-size: 0.86rem;
}
</style>
