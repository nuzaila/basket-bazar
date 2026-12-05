<template>
  <header class="bb-header">
    <div class="bb-header-inner">
      <div class="bb-top-row">
        <router-link to="/" class="bb-brand">
          <img src="/images/logo.svg" alt="Basket Bazaar Logo" class="bb-logo" />
          <span class="bb-brand-title">Basket Bazaar</span>
        </router-link>

        <div class="bb-actions">
          <router-link :to="store.user ? '/account' : '/login'" class="bb-icon-btn" :title="store.user ? store.user.name : 'Sign In'">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8">
              <circle cx="12" cy="12" r="10" />
              <circle cx="12" cy="9" r="3" />
              <path d="M6.5 18.5c1.5-2.5 3.6-3.5 5.5-3.5s4 1 5.5 3.5" />
            </svg>
            <span v-if="store.user" class="bb-user-chip">{{ store.user.name }}</span>
          </router-link>

          <router-link to="/cart" class="bb-icon-btn bb-cart-link" title="My Cart">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">
              <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.16 14.26l.03-.12.9-1.64h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0 0 20 3.5H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 14.37 5.48 15.5 6.8 15.5H19v-2H7.42c-.14 0-.25-.11-.25-.24z"/>
            </svg>
            <span v-if="cartCount > 0" class="bb-cart-badge">{{ cartCount }}</span>
          </router-link>
        </div>
      </div>

      <form class="bb-search-row" @submit.prevent="submitSearch">
        <span class="bb-search-icon">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-3.5-3.5" />
          </svg>
        </span>
        <input
          v-model="searchText"
          type="search"
          placeholder="Search Products"
          aria-label="Search Products"
          class="bb-search-input"
        />
      </form>

      <nav class="bb-nav">
        <router-link to="/" class="bb-nav-link" exact-active-class="active">Home</router-link>
        <router-link to="/categories" class="bb-nav-link" :class="{ active: isCategoryRoute }">Categories</router-link>
        <router-link to="/offers" class="bb-nav-link" active-class="active">Offers</router-link>
        <router-link to="/about" class="bb-nav-link" active-class="active">About</router-link>
        <router-link to="/contact" class="bb-nav-link" active-class="active">Contact us</router-link>
      </nav>
    </div>
  </header>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { store } from '../stores/store'

const router = useRouter()
const route = useRoute()
const searchText = ref(typeof route.query.search === 'string' ? route.query.search : '')

watch(
  () => route.query.search,
  (val) => {
    searchText.value = typeof val === 'string' ? val : ''
  }
)

const cartCount = computed(() => store.cart.reduce((sum, i) => sum + i.quantity, 0))
const isCategoryRoute = computed(() => route.path.startsWith('/categories') || route.path.startsWith('/product'))

function submitSearch() {
  const q = searchText.value.trim()
  router.push({ path: '/categories', query: q ? { search: q } : {} })
}
</script>

<style scoped>
.bb-header {
  background: #ffffff;
  border-bottom: 1px solid #e5e7eb;
  position: sticky;
  top: 0;
  z-index: 40;
}

.bb-header-inner {
  max-width: 1120px;
  margin: 0 auto;
  padding: 12px 16px 0;
}

.bb-top-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.bb-brand {
  display: flex;
  align-items: center;
  gap: 10px;
}

.bb-logo {
  width: 44px;
  height: 44px;
  border-radius: 50%;
}

.bb-brand-title {
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--bb-green);
}

.bb-actions {
  display: flex;
  align-items: center;
  gap: 16px;
}

.bb-icon-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #1f2937;
  position: relative;
}

.bb-user-chip {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--bb-green);
}

.bb-cart-badge {
  position: absolute;
  top: -7px;
  right: -9px;
  background: var(--bb-green);
  color: #ffffff;
  font-size: 0.72rem;
  font-weight: 700;
  min-width: 18px;
  height: 18px;
  border-radius: 999px;
  display: grid;
  place-items: center;
  padding: 0 4px;
}

.bb-search-row {
  margin-top: 12px;
  position: relative;
  display: flex;
  align-items: center;
}

.bb-search-icon {
  position: absolute;
  left: 16px;
  color: #6b7280;
  display: flex;
  pointer-events: none;
}

.bb-search-input {
  width: 100%;
  padding: 10px 16px 10px 42px;
  border: 1px solid #d1d5db;
  border-radius: 999px;
  font-size: 0.95rem;
  outline: none;
  background: #ffffff;
}

.bb-search-input:focus {
  border-color: var(--bb-green);
}

.bb-nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  max-width: 680px;
  margin: 10px auto 0;
  gap: 8px;
  overflow-x: auto;
}

.bb-nav-link {
  padding: 8px 10px;
  font-size: 0.96rem;
  font-weight: 500;
  color: #374151;
  border-bottom: 2.5px solid transparent;
  white-space: nowrap;
}

.bb-nav-link.active {
  color: var(--bb-green);
  border-bottom-color: var(--bb-green);
  font-weight: 600;
}
</style>
