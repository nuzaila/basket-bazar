<template>
  <div class="page-container">
    <!-- Category Pills -->
    <div class="cat-tabs">
      <router-link to="/categories" class="cat-pill" :class="{ active: !selectedCatId && !searchQuery }">
        All Products
      </router-link>
      <router-link
        v-for="cat in categories"
        :key="cat.id"
        :to="`/categories/${cat.id}`"
        class="cat-pill"
        :class="{ active: selectedCatId === cat.id }"
      >
        {{ cat.name }}
      </router-link>
    </div>

    <div class="cat-header">
      <div>
        <h1>{{ pageHeading }}</h1>
        <p class="item-count">{{ products.length }} Items</p>
      </div>

      <div class="sort-wrap">
        <label for="sort-select" class="sr-only">Sort products</label>
        <select id="sort-select" v-model="sortBy" class="sort-select" @change="fetchProducts">
          <option value="">Sort by</option>
          <option value="price_asc">Price: Low to High</option>
          <option value="price_desc">Price: High to Low</option>
          <option value="name_asc">Name: A to Z</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="empty-state">Loading products...</div>
    <div v-else-if="products.length === 0" class="empty-state">
      No products found matching your selection.
    </div>
    <div v-else class="product-grid">
      <ProductCard v-for="p in products" :key="p.id" :product="p" />
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../services/api'
import ProductCard from '../components/ProductCard.vue'

const route = useRoute()
const categories = ref([])
const products = ref([])
const sortBy = ref('')
const loading = ref(true)

const selectedCatId = computed(() => (route.params.id ? Number(route.params.id) : null))
const searchQuery = computed(() => (typeof route.query.search === 'string' ? route.query.search.trim() : ''))

const pageHeading = computed(() => {
  if (searchQuery.value) return `Search results for "${searchQuery.value}"`
  if (selectedCatId.value) {
    const found = categories.value.find((c) => c.id === selectedCatId.value)
    return found ? found.name : 'Category'
  }
  return 'All Products'
})

async function fetchProducts() {
  loading.value = true
  try {
    products.value = await api.getProducts({
      category_id: selectedCatId.value || undefined,
      search: searchQuery.value || undefined,
      sort: sortBy.value || undefined,
    })
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  categories.value = await api.getCategories()
  await fetchProducts()
})

watch([selectedCatId, searchQuery], fetchProducts)
</script>

<style scoped>
.cat-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 18px;
}

.cat-pill {
  padding: 7px 14px;
  border-radius: 999px;
  border: 1px solid #d1d5db;
  background: #ffffff;
  font-size: 0.88rem;
  font-weight: 500;
}

.cat-pill.active {
  background: var(--bb-green);
  color: #ffffff;
  border-color: var(--bb-green);
}

.cat-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 18px;
}

.cat-header h1 {
  margin: 0;
  font-size: 1.5rem;
}

.item-count {
  margin: 4px 0 0;
  color: var(--bb-muted);
  font-size: 0.92rem;
}

.sort-select {
  padding: 8px 14px;
  border-radius: 8px;
  border: 1px solid #d1d5db;
  background: #ffffff;
  font-size: 0.92rem;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.empty-state {
  padding: 40px 16px;
  text-align: center;
  background: #ffffff;
  border: 1px solid var(--bb-border);
  border-radius: 12px;
  color: var(--bb-muted);
}

.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
}

@media (max-width: 768px) {
  .product-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 480px) {
  .product-grid {
    grid-template-columns: 1fr;
  }
}
</style>
