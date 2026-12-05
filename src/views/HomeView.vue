<template>
  <div class="page-container">
    <!-- Hero Carousel (Figure B.2) -->
    <section class="hero-card">
      <div class="hero-copy">
        <h1>{{ slides[activeSlide].title }}</h1>
        <p>{{ slides[activeSlide].subtitle }}</p>
        <router-link :to="slides[activeSlide].ctaTo" class="hero-btn">
          {{ slides[activeSlide].ctaText }}
        </router-link>
      </div>
      <div class="hero-media">
        <img src="/images/hero-cart.svg" alt="Fresh groceries basket" />
      </div>
    </section>

    <div class="hero-dots" role="tablist" aria-label="Hero slides">
      <button
        v-for="(_, idx) in slides"
        :key="idx"
        type="button"
        class="dot"
        :class="{ active: activeSlide === idx }"
        :aria-label="`Slide ${idx + 1}`"
        @click="activeSlide = idx"
      />
    </div>

    <!-- Shop By Category -->
    <section class="section-block">
      <h2 class="section-title">Shop By Category</h2>
      <div class="category-grid">
        <router-link
          v-for="cat in categories"
          :key="cat.id"
          :to="`/categories/${cat.id}`"
          class="cat-tile"
        >
          <div class="cat-img-box">
            <img :src="cat.image_url" :alt="cat.name" />
          </div>
          <span>{{ cat.name }}</span>
        </router-link>

        <router-link to="/categories" class="cat-tile">
          <div class="cat-img-box more-circle">
            <span>•••</span>
          </div>
          <span>More</span>
        </router-link>
      </div>
    </section>

    <!-- Special Offers -->
    <section class="section-block">
      <div class="section-header">
        <h2 class="section-title">Special Offers</h2>
        <router-link to="/offers" class="view-all-link">View all offers →</router-link>
      </div>
      <div v-if="loading" class="loading-box">Loading products...</div>
      <div v-else class="offers-grid">
        <ProductCard v-for="prod in specialOffers" :key="prod.id" :product="prod" />
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { api } from '../services/api'
import ProductCard from '../components/ProductCard.vue'

const slides = [
  {
    title: 'Fresh groceries delivered to your door',
    subtitle: 'Akkaraipattu, Addalaichenai, Palamunai',
    ctaText: 'Shop now',
    ctaTo: '/categories',
  },
  {
    title: 'Weekly Supermarket Offers & Discounts',
    subtitle: 'Save up to 25% on daily essentials and fresh fruit',
    ctaText: 'View Offers',
    ctaTo: '/offers',
  },
  {
    title: 'Easy Cash on Delivery Ordering',
    subtitle: 'Open daily 7am to 12am · Fast local delivery',
    ctaText: 'Browse Categories',
    ctaTo: '/categories/2',
  },
]

const activeSlide = ref(0)
const categories = ref([])
const specialOffers = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const [cats, offerProds] = await Promise.all([
      api.getCategories(),
      api.getProducts({ offers_only: true }),
    ])
    categories.value = cats
    specialOffers.value = offerProds
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.hero-card {
  background: linear-gradient(135deg, #3e7a09 0%, #529c11 100%);
  border-radius: 16px;
  padding: 26px 28px;
  color: #ffffff;
  display: grid;
  grid-template-columns: 1.3fr 1fr;
  align-items: center;
  gap: 20px;
}

.hero-copy h1 {
  margin: 0 0 10px;
  font-size: clamp(1.45rem, 3vw, 2.2rem);
  line-height: 1.2;
}

.hero-copy p {
  margin: 0 0 18px;
  color: #e6f6da;
  font-size: 1rem;
}

.hero-btn {
  display: inline-block;
  background: #ffffff;
  color: #1f2937;
  font-weight: 700;
  padding: 10px 22px;
  border-radius: 999px;
  font-size: 0.95rem;
}

.hero-btn:hover {
  background: #f0fdf4;
}

.hero-media {
  display: flex;
  justify-content: center;
}

.hero-media img {
  width: 100%;
  max-width: 280px;
  border-radius: 12px;
}

.hero-dots {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-top: 12px;
}

.dot {
  width: 11px;
  height: 11px;
  border-radius: 50%;
  border: none;
  background: #d1d5db;
  cursor: pointer;
  padding: 0;
}

.dot.active {
  background: var(--bb-green);
}

.section-block {
  margin-top: 28px;
}

.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.section-title {
  margin: 0 0 14px;
  font-size: 1.35rem;
  font-weight: 700;
}

.section-header .section-title {
  margin-bottom: 0;
}

.view-all-link {
  color: var(--bb-green);
  font-weight: 600;
  font-size: 0.92rem;
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
}

.cat-tile {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  text-align: center;
  font-weight: 600;
  font-size: 0.94rem;
  padding: 10px;
  border-radius: 12px;
  background: #ffffff;
  border: 1px solid #eceff1;
  transition: transform 0.15s ease, border-color 0.15s ease;
}

.cat-tile:hover {
  transform: translateY(-2px);
  border-color: var(--bb-green);
}

.cat-img-box {
  width: 90px;
  height: 82px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.cat-img-box img {
  max-width: 100%;
  max-height: 100%;
}

.more-circle {
  width: 72px;
  height: 72px;
  margin: 5px 0;
  border-radius: 50%;
  border: 2.5px solid #3b82f6;
  color: #3b82f6;
  font-size: 1.4rem;
  font-weight: 700;
  letter-spacing: 2px;
}

.offers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
  gap: 16px;
}

.loading-box {
  padding: 24px;
  text-align: center;
  color: var(--bb-muted);
}

@media (max-width: 720px) {
  .hero-card {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .category-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
</style>
