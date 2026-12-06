<template>
  <div class="page-container">
    <div v-if="!store.user" class="card guest-box">
      <h2>Please sign in to view your account and order history</h2>
      <router-link to="/login?redirect=/account" class="btn-primary">Sign In</router-link>
    </div>

    <template v-else>
      <div class="card profile-bar">
        <div>
          <h1>{{ store.user.name }}</h1>
          <p>{{ store.user.email }} · {{ store.user.phone }}</p>
          <p class="addr-line">{{ store.user.address }}, {{ store.user.city }}</p>
        </div>
        <button type="button" class="btn-outline" @click="logout">Sign Out</button>
      </div>

      <h2 class="orders-heading">My Order History</h2>
      <div v-if="loading" class="card empty-orders">Loading orders...</div>
      <div v-else-if="orders.length === 0" class="card empty-orders">
        You haven't placed any orders yet.
      </div>
      <div v-else class="orders-list">
        <div v-for="order in orders" :key="order.id" class="card order-card">
          <div class="order-top">
            <div>
              <strong>Order {{ order.order_code }}</strong>
              <span class="order-date">{{ order.created_at }}</span>
            </div>
            <span class="status-badge" :class="order.status.toLowerCase().replace(/\s+/g, '-')">
              {{ order.status }}
            </span>
          </div>
          <p class="order-dest">Deliver to: {{ order.full_name }}, {{ order.address }}, {{ order.city }} (COD)</p>
          <ul v-if="order.items && order.items.length" class="order-items">
            <li v-for="(item, idx) in order.items" :key="idx">
              {{ item.product_name }} × {{ item.quantity }} — Rs. {{ Number(item.line_total).toFixed(0) }}
            </li>
          </ul>
          <div class="order-total">Total: Rs. {{ Number(order.total).toFixed(0) }}</div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { api } from '../services/api'
import { clearAuth, showToast, store } from '../stores/store'

const router = useRouter()
const orders = ref([])
const loading = ref(false)

onMounted(async () => {
  if (!store.user) return
  loading.value = true
  try {
    orders.value = await api.getOrders(store.user.id)
  } finally {
    loading.value = false
  }
})

function logout() {
  clearAuth()
  showToast('Signed out successfully.')
  router.push('/login')
}
</script>

<style scoped>
.guest-box,
.empty-orders {
  padding: 36px;
  text-align: center;
}

.profile-bar {
  padding: 20px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
}

.profile-bar h1 {
  margin: 0 0 4px;
}

.profile-bar p {
  margin: 2px 0;
  color: var(--bb-muted);
}

.orders-heading {
  margin: 24px 0 12px;
}

.orders-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.order-card {
  padding: 18px 20px;
}

.order-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  margin-bottom: 8px;
}

.order-date {
  margin-left: 10px;
  color: var(--bb-muted);
  font-size: 0.85rem;
}

.status-badge {
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 0.82rem;
  font-weight: 700;
  background: #fef3c7;
  color: #92400e;
}

.status-badge.delivered {
  background: var(--bb-green-soft);
  color: var(--bb-green-dark);
}

.status-badge.shipped,
.status-badge.out-for-delivery {
  background: #dbeafe;
  color: #1e40af;
}

.order-dest {
  margin: 0 0 8px;
  font-size: 0.9rem;
  color: #4b5563;
}

.order-items {
  margin: 0 0 8px;
  padding-left: 18px;
  font-size: 0.9rem;
}

.order-total {
  font-weight: 700;
  color: var(--bb-green);
}
</style>
