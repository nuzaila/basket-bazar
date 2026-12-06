<template>
  <div class="admin-container">
    <h1 class="page-heading">☰ Manage Orders</h1>

    <div class="admin-card table-card">
      <div class="table-scroll">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Delivery Area</th>
              <th>Total (COD)</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in orders" :key="order.id">
              <td><strong>{{ order.order_code }}</strong></td>
              <td>
                <div>{{ order.full_name }}</div>
                <small>{{ order.phone }}</small>
              </td>
              <td>{{ order.address }}, <strong>{{ order.city }}</strong></td>
              <td>Rs. {{ Number(order.total).toFixed(0) }}</td>
              <td>
                <select :value="order.status" class="status-select" @change="updateStatus(order, $event.target.value)">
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

const orders = ref([])

async function load() {
  orders.value = await adminApi.getOrders()
}

async function updateStatus(order, status) {
  await adminApi.updateOrderStatus(order.id, status)
  order.status = status
  showToast(`Order ${order.order_code} marked as ${status}`)
}

onMounted(load)
</script>

<style scoped>
.page-heading { margin: 0 0 16px; font-size: 1.5rem; }
.table-card { overflow: hidden; }
.table-scroll { overflow-x: auto; }
.adm-table { width: 100%; border-collapse: collapse; }
.adm-table th { background: var(--admin-mint-table); text-align: left; padding: 12px 14px; }
.adm-table td { padding: 12px 14px; border-bottom: 1px solid #e5e7eb; background: #f9fafb; }
.status-select { padding: 6px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-weight: 600; }
</style>
