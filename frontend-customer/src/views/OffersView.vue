<template>
  <div class="page-container">
    <div class="offers-banner">
      <h1>Special Offers & Promotions</h1>
      <p>Active supermarket discounts in Akkaraipattu, Addalaichenai & Palamunai</p>
    </div>

    <div v-if="promotions.length > 0" class="promo-strip">
      <div v-for="promo in promotions" :key="promo.id" class="promo-chip">
        <strong>{{ promo.offer_name }}</strong>
        <span>{{ Math.round(promo.discount_percent) }}% OFF</span>
        <small>Valid from {{ promo.valid_from }}</small>
      </div>
    </div>

    <h2 class="sub-heading">Discounted Products</h2>
    <div v-if="loading" class="empty-box">Loading offers...</div>
    <div v-else-if="offerProducts.length === 0" class="empty-box">
      No active product promotions at the moment.
    </div>
    <div v-else class="offers-grid">
      <ProductCard v-for="p in offerProducts" :key="p.id" :product="p" />
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { api } from '../services/api'
import ProductCard from '../components/ProductCard.vue'

const promotions = ref([])
const offerProducts = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const [promos, prods] = await Promise.all([
      api.getPromotions(),
      api.getProducts({ offers_only: true }),
    ])
    promotions.value = promos
    offerProducts.value = prods
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.offers-banner {
  background: var(--bb-green);
  color: #ffffff;
  border-radius: 14px;
  padding: 24px;
  margin-bottom: 20px;
}

.offers-banner h1 {
  margin: 0 0 6px;
}

.offers-banner p {
  margin: 0;
  color: #e6f6da;
}

.promo-strip {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
  gap: 12px;
  margin-bottom: 24px;
}

.promo-chip {
  background: var(--bb-green-soft);
  border: 1px solid #cce7b6;
  border-radius: 10px;
  padding: 12px 14px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.promo-chip span {
  color: var(--bb-orange);
  font-weight: 700;
}

.promo-chip small {
  color: var(--bb-muted);
}

.sub-heading {
  margin: 0 0 14px;
  font-size: 1.25rem;
}

.offers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
}

.empty-box {
  padding: 32px;
  text-align: center;
  background: #ffffff;
  border-radius: 12px;
  border: 1px solid var(--bb-border);
  color: var(--bb-muted);
}
</style>
