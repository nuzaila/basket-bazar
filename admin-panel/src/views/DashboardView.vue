<template>
  <div class="admin-container">
    <h1 class="page-heading">☰ Dashboard</h1>

    <!-- 4 Stat Cards matching Figure B.10 -->
    <div class="stats-grid">
      <router-link to="/products" class="stat-card">
        <div class="stat-top">
          <span>Product</span>
          <span class="stat-icon">💵</span>
        </div>
        <div class="stat-val">[{{ stats.products }}]</div>
      </router-link>

      <router-link to="/offers" class="stat-card">
        <div class="stat-top">
          <span>Offers</span>
          <span class="stat-icon">📈</span>
        </div>
        <div class="stat-val">[{{ stats.offers }}]</div>
      </router-link>

      <router-link to="/orders" class="stat-card">
        <div class="stat-top">
          <span>Orders</span>
          <span class="stat-icon">🛒</span>
        </div>
        <div class="stat-val">[{{ stats.orders }}]</div>
      </router-link>

      <div class="stat-card">
        <div class="stat-top">
          <span>Customers</span>
          <span class="stat-icon">👥</span>
        </div>
        <div class="stat-val">[{{ stats.customers }}]</div>
      </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="admin-card table-card">
      <div class="table-head-bar">
        <h2>Recent Orders</h2>
        <router-link to="/orders" class="view-all">Manage All Orders →</router-link>
      </div>
      <div class="table-scroll">
        <table class="orders-table">
          <thead>
            <tr>
              <th>Order Id</th>
              <th>Customer</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in recentOrders" :key="order.id">
              <td><strong>{{ order.order_code }}</strong></td>
              <td>{{ order.full_name }}</td>
              <td>Rs {{ Number(order.total).toFixed(0) }}</td>
              <td>
                <select
                  :value="order.status"
                  class="status-select"
                  @change="changeStatus(order, $event.target.value)"
                >
                  <option value="Pending">Pending</option>
                  <option value="Out for Delivery">Out for Delivery</option>
                  <option value="Shipped">Shipped</option>
                  <option value="Delivered">Delivered</option>
                  <option value="Cancelled">Cancelled</option>
                </select>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { adminApi, showToast } from '../services/adminApi'

const stats = ref({ products: 0, offers: 0, orders: 0, customers: 0 })
const recentOrders = ref([])

async function loadDashboard() {
  const data = await adminApi.getDashboard()
  stats.value = data.stats
  recentOrders.value = data.recent_orders
}

async function changeStatus(order, newStatus) {
  await adminApi.updateOrderStatus(order.id, newStatus)
  order.status = newStatus
  showToast(`Order ${order.order_code} updated to ${newStatus}`)
}

onMounted(loadDashboard)
</script>

<style scoped>
.page-heading {
  margin: 0 0 18px;
  font-size: 1.5rem;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  background: #e5e7eb;
  border-radius: 10px;
  padding: 18px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  transition: transform 0.15s ease;
}

.stat-card:hover {
  transform: translateY(-2px);
}

.stat-top {
  display: flex;
  justify-content: space-between;
  font-weight: 600;
  color: #111827;
}

.stat-val {
  font-size: 1.65rem;
  font-weight: 700;
  text-align: center;
}

.table-card {
  overflow: hidden;
}

.table-head-bar {
  padding: 14px 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.table-head-bar h2 {
  margin: 0;
  font-size: 1.15rem;
}

.view-all {
  color: var(--admin-green);
  font-weight: 600;
  font-size: 0.9rem;
}

.table-scroll {
  overflow-x: auto;
}

.orders-table {
  width: 100%;
  border-collapse: collapse;
}

.orders-table th {
  background: var(--admin-mint-table);
  text-align: left;
  padding: 12px 14px;
}

.orders-table td {
  padding: 12px 14px;
  border-bottom: 1px solid #e5e7eb;
}

.status-select {
  padding: 5px 10px;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
  background: #ffffff;
  font-weight: 600;
}

@media (max-width: 768px) {
  .stats-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
</style>
