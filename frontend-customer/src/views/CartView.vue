<template>
  <div class="page-container">
    <h1 class="cart-title">My Cart</h1>

    <div v-if="store.cart.length === 0" class="card empty-cart">
      <p>Your shopping cart is currently empty.</p>
      <router-link to="/categories" class="btn-primary">Browse Products</router-link>
    </div>

    <div v-else class="cart-layout">
      <!-- Cart Items Table (Figure B.5) -->
      <div class="card table-wrap">
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in store.cart" :key="item.product_id">
              <td class="prod-cell">
                <img :src="item.image_url" :alt="item.name" class="cart-thumb" />
                <span>{{ item.name }}</span>
              </td>
              <td>Rs.{{ Number(item.unit_price).toFixed(0) }}</td>
              <td>
                <div class="mini-stepper">
                  <button type="button" @click="updateCartQuantity(item.product_id, item.quantity - 1)">-</button>
                  <span>{{ item.quantity }}</span>
                  <button type="button" @click="updateCartQuantity(item.product_id, item.quantity + 1)">+</button>
                </div>
              </td>
              <td>Rs.{{ Number(item.unit_price * item.quantity).toFixed(0) }}</td>
              <td>
                <button type="button" class="remove-btn" title="Remove item" @click="removeFromCart(item.product_id)">
                  ✕
                </button>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="subtotal-bar">
          <span>Subtotal</span>
          <strong>Rs.{{ totals.subtotal.toFixed(0) }}</strong>
        </div>
      </div>

      <!-- Delivery Details & Order Summary -->
      <form class="checkout-grid" @submit.prevent="submitOrder">
        <div class="card delivery-box">
          <h2>Delivery Details</h2>

          <div v-if="errorMsg" class="alert-error" style="margin-bottom: 12px">{{ errorMsg }}</div>
          <div v-if="!store.user" class="login-notice">
            Please <router-link to="/login?redirect=/cart">log in</router-link> before placing an order (FR02).
          </div>

          <label class="field-label">
            Full Name
            <input v-model="form.full_name" type="text" placeholder="Enter your name" required />
          </label>

          <label class="field-label">
            Phone Number
            <input v-model="form.phone" type="tel" placeholder="Enter phone number" required />
          </label>

          <label class="field-label">
            Address
            <input v-model="form.address" type="text" placeholder="Enter Address" required />
          </label>

          <label class="field-label">
            City
            <select v-model="form.city" required>
              <option v-for="c in ALLOWED_CITIES" :key="c" :value="c">{{ c }}</option>
            </select>
          </label>
          <p class="delivery-note">We deliver to Akkaraipattu, Addalaichenai and Palamunai only.</p>
        </div>

        <div class="card summary-box">
          <h2>Order Summary</h2>
          <div class="summary-line">
            <span>Item({{ totals.itemCount }})</span>
            <span>Rs.{{ totals.subtotal.toFixed(0) }}</span>
          </div>
          <div class="summary-line">
            <span>Delivery Fee</span>
            <span>Rs. {{ totals.deliveryFee.toFixed(0) }}</span>
          </div>
          <div class="summary-line">
            <span>Payment Method</span>
            <span>Cash on Delivery (COD)</span>
          </div>
          <hr />
          <div class="summary-total">
            <span>Total</span>
            <strong>Rs.{{ totals.total.toFixed(0) }}</strong>
          </div>

          <button type="submit" class="btn-primary place-btn" :disabled="submitting">
            {{ submitting ? 'Placing Order...' : 'Place the Order' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { ALLOWED_CITIES, api } from '../services/api'
import { cartTotals, clearCart, removeFromCart, showToast, store, updateCartQuantity } from '../stores/store'

const router = useRouter()
const totals = computed(() => cartTotals())
const submitting = ref(false)
const errorMsg = ref('')

const form = reactive({
  full_name: store.user?.name || '',
  phone: store.user?.phone || '',
  address: store.user?.address || '',
  city: ALLOWED_CITIES.includes(store.user?.city) ? store.user.city : 'Akkaraipattu',
})

async function submitOrder() {
  errorMsg.value = ''
  if (!store.user) {
    showToast('Please log in before placing an order.', 'error')
    router.push('/login?redirect=/cart')
    return
  }
  if (!ALLOWED_CITIES.includes(form.city)) {
    errorMsg.value = 'Delivery is only available in Akkaraipattu, Addalaichenai, and Palamunai.'
    return
  }

  submitting.value = true
  try {
    const order = await api.placeOrder(
      {
        full_name: form.full_name.trim(),
        phone: form.phone.trim(),
        address: form.address.trim(),
        city: form.city,
        items: store.cart.map((i) => ({ product_id: i.product_id, quantity: i.quantity })),
      },
      store.user.id
    )
    clearCart()
    const cleanCode = String(order.order_code || '#0032').replace('#', '')
    router.push({ name: 'order-confirmation', params: { code: cleanCode } })
  } catch (err) {
    errorMsg.value = err.message || 'Could not place order.'
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.cart-title {
  margin: 0 0 16px;
}

.empty-cart {
  padding: 48px 20px;
  text-align: center;
}

.empty-cart p {
  margin: 0 0 16px;
  color: var(--bb-muted);
}

.cart-layout {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.table-wrap {
  overflow-x: auto;
}

.cart-table {
  width: 100%;
  border-collapse: collapse;
}

.cart-table th,
.cart-table td {
  padding: 12px 14px;
  border-bottom: 1px solid var(--bb-border);
  text-align: left;
}

.prod-cell {
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: 600;
}

.cart-thumb {
  width: 46px;
  height: 46px;
  object-fit: contain;
}

.mini-stepper {
  display: inline-flex;
  align-items: center;
  border: 1px solid #d1d5db;
  border-radius: 6px;
}

.mini-stepper button {
  width: 28px;
  height: 28px;
  border: none;
  background: #f3f4f6;
  cursor: pointer;
}

.mini-stepper span {
  min-width: 30px;
  text-align: center;
  font-weight: 600;
}

.remove-btn {
  border: none;
  background: transparent;
  color: #dc2626;
  cursor: pointer;
  font-size: 1rem;
}

.subtotal-bar {
  display: flex;
  justify-content: space-between;
  padding: 14px 18px;
  font-weight: 600;
  background: #fafafa;
}

.checkout-grid {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 20px;
  align-items: start;
}

.delivery-box,
.summary-box {
  padding: 20px;
}

.delivery-box h2,
.summary-box h2 {
  margin: 0 0 14px;
  font-size: 1.15rem;
  text-align: center;
}

.login-notice {
  background: #fef3c7;
  color: #92400e;
  padding: 10px 12px;
  border-radius: 8px;
  font-size: 0.88rem;
  margin-bottom: 12px;
}

.login-notice a {
  text-decoration: underline;
  font-weight: 700;
}

.field-label {
  display: block;
  margin-bottom: 12px;
  font-size: 0.9rem;
  font-weight: 600;
}

.field-label input,
.field-label select {
  width: 100%;
  margin-top: 4px;
  padding: 10px 12px;
  border: none;
  border-radius: 6px;
  background: var(--bb-input-bg);
  font-size: 0.94rem;
}

.delivery-note {
  margin: 4px 0 0;
  font-size: 0.8rem;
  color: var(--bb-muted);
}

.summary-line {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
  font-size: 0.95rem;
}

.summary-total {
  display: flex;
  justify-content: space-between;
  font-size: 1.15rem;
  font-weight: 700;
  margin: 12px 0 18px;
}

.summary-total strong {
  color: var(--bb-green);
}

.place-btn {
  width: 100%;
  padding: 12px;
  font-size: 1rem;
}

@media (max-width: 768px) {
  .checkout-grid {
    grid-template-columns: 1fr;
  }
}
</style>
