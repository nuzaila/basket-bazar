<template>
  <div class="page-container confirm-wrap">
    <div class="card confirm-card">
      <div class="check-ring">
        <div class="check-circle">
          <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="#ffffff" stroke-width="3">
            <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </div>
      </div>

      <h1>Thank You!</h1>
      <p class="confirm-sub">Your order has been placed successfully.</p>
      <p class="order-id">Order ID: #{{ route.params.code || '0032' }}</p>
      <p class="cod-note">Payment Method: Cash on Delivery (COD)</p>

      <div class="confirm-actions">
        <router-link to="/account" class="btn-outline">View My Orders</router-link>
        <router-link to="/categories" class="btn-primary">Continue Shopping</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRoute } from 'vue-router'

const route = useRoute()
</script>

<style scoped>
.confirm-wrap {
  display: flex;
  justify-content: center;
  padding-top: 36px;
}

.confirm-card {
  max-width: 520px;
  width: 100%;
  padding: 44px 28px;
  text-align: center;
}

.check-ring {
  width: 112px;
  height: 112px;
  margin: 0 auto 22px;
  border-radius: 50%;
  background: var(--bb-green-soft);
  display: grid;
  place-items: center;
}

.check-circle {
  width: 68px;
  height: 68px;
  border-radius: 50%;
  background: var(--bb-green);
  display: grid;
  place-items: center;
}

h1 {
  margin: 0 0 8px;
  font-size: 2rem;
}

.confirm-sub {
  margin: 0 0 18px;
  color: var(--bb-muted);
  font-size: 1.02rem;
}

.order-id {
  margin: 0 0 8px;
  color: var(--bb-green);
  font-size: 1.25rem;
  font-weight: 700;
}

.cod-note {
  margin: 0 0 26px;
  font-size: 0.88rem;
  color: var(--bb-muted);
}

.confirm-actions {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
}
</style>
