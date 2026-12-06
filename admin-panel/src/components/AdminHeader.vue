<template>
  <header class="adm-header">
    <!-- Top green bar matching Figure B.9 - B.12 -->
    <div class="adm-top-bar">
      <div class="adm-top-inner">
        <button type="button" class="back-btn" title="Back" @click="$router.back()">&lt;</button>
        <router-link to="/" class="adm-brand">
          <img src="/images/logo.svg" alt="Basket Bazar Logo" class="adm-logo" />
          <span>Basket Bazar</span>
        </router-link>
        <div class="adm-top-right">
          <a href="http://localhost:5173" target="_blank" rel="noopener" class="store-link">
            Customer Store ↗
          </a>
          <button v-if="adminStore.admin" type="button" class="logout-btn" @click="logout">
            Logout
          </button>
        </div>
      </div>
    </div>

    <!-- Search & Nav bar -->
    <div class="adm-sub-bar">
      <div class="adm-sub-inner">
        <div class="adm-search-row">
          <button type="button" class="hamburger-btn" aria-label="Menu" @click="mobileNavOpen = !mobileNavOpen">☰</button>
          <form class="adm-search-form" @submit.prevent="onSearch">
            <input v-model="searchInput" type="search" placeholder="Search Product" />
            <button type="submit" aria-label="Search">🔍</button>
          </form>
          <div class="adm-profile-badge">
            <span>👤</span>
            <small>{{ adminStore.admin ? adminStore.admin.username : 'Admin' }}</small>
          </div>
        </div>

        <nav v-if="adminStore.token" class="adm-nav" :class="{ open: mobileNavOpen }">
          <router-link to="/" exact-active-class="active">Home</router-link>
          <router-link to="/products" active-class="active">Products</router-link>
          <router-link to="/categories" active-class="active">Categories</router-link>
          <router-link to="/offers" active-class="active">Offers</router-link>
          <router-link to="/orders" active-class="active">Orders</router-link>
          <router-link to="/inquiries" active-class="active">Inquiries</router-link>
        </nav>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { adminStore, clearAdminAuth, showToast } from '../services/adminApi'

const router = useRouter()
const searchInput = ref('')
const mobileNavOpen = ref(false)

function onSearch() {
  adminStore.searchQuery = searchInput.value.trim()
  router.push('/products')
}

function logout() {
  clearAdminAuth()
  showToast('Admin logged out.')
  router.push('/login')
}
</script>

<style scoped>
.adm-top-bar {
  background: var(--admin-header);
  color: #ffffff;
}

.adm-top-inner {
  max-width: 1140px;
  margin: 0 auto;
  padding: 10px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.back-btn {
  background: transparent;
  border: none;
  color: #ffffff;
  font-size: 1.4rem;
  cursor: pointer;
}

.adm-brand {
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: 700;
  font-size: 1.2rem;
}

.adm-logo {
  width: 40px;
  height: 40px;
  border-radius: 50%;
}

.adm-top-right {
  display: flex;
  align-items: center;
  gap: 10px;
}

.store-link {
  font-size: 0.84rem;
  background: rgba(255, 255, 255, 0.16);
  padding: 6px 10px;
  border-radius: 6px;
}

.logout-btn {
  background: #ffffff;
  color: var(--admin-header);
  border: none;
  border-radius: 6px;
  padding: 6px 12px;
  font-weight: 700;
  cursor: pointer;
  font-size: 0.84rem;
}

.adm-sub-bar {
  background: #ffffff;
  border-bottom: 1px solid #e5e7eb;
}

.adm-sub-inner {
  max-width: 1140px;
  margin: 0 auto;
  padding: 10px 16px;
}

.adm-search-row {
  display: flex;
  align-items: center;
  gap: 12px;
}

.hamburger-btn {
  background: #f3f4f6;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  padding: 6px 10px;
  cursor: pointer;
  font-size: 1.05rem;
}

.adm-search-form {
  flex: 1;
  display: flex;
  align-items: center;
  background: #f3f4f6;
  border-radius: 999px;
  padding: 4px 12px;
}

.adm-search-form input {
  flex: 1;
  border: none;
  background: transparent;
  outline: none;
  padding: 6px;
  font-size: 0.94rem;
}

.adm-search-form button {
  border: none;
  background: transparent;
  cursor: pointer;
}

.adm-profile-badge {
  display: flex;
  align-items: center;
  gap: 6px;
  font-weight: 600;
}

.adm-nav {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 10px;
}

.adm-nav a {
  padding: 6px 14px;
  border-radius: 8px;
  font-size: 0.92rem;
  font-weight: 600;
  color: #374151;
}

.adm-nav a.active {
  background: #22c55e;
  color: #ffffff;
}
</style>
