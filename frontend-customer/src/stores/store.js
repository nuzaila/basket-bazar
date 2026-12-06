import { reactive } from 'vue'
import { onOfflineModeChange } from '../services/api'
import { DELIVERY_FEE } from '../services/mockData'

const savedCart = (() => {
  try {
    return JSON.parse(localStorage.getItem('bb_customer_cart') || '[]')
  } catch {
    return []
  }
})()

const savedUser = (() => {
  try {
    return JSON.parse(localStorage.getItem('bb_customer_user') || 'null')
  } catch {
    return null
  }
})()

export const store = reactive({
  user: savedUser,
  token: localStorage.getItem('bb_customer_token') || '',
  cart: savedCart,
  searchQuery: '',
  isOfflineDemo: false,
  toast: null,
})

onOfflineModeChange((offline) => {
  store.isOfflineDemo = offline
})

function persistCart() {
  localStorage.setItem('bb_customer_cart', JSON.stringify(store.cart))
}

export function showToast(message, type = 'success') {
  store.toast = { message, type }
  setTimeout(() => {
    if (store.toast?.message === message) {
      store.toast = null
    }
  }, 3200)
}

export function setAuth(user, token) {
  store.user = user
  store.token = token
  localStorage.setItem('bb_customer_user', JSON.stringify(user))
  localStorage.setItem('bb_customer_token', token)
}

export function clearAuth() {
  store.user = null
  store.token = ''
  localStorage.removeItem('bb_customer_user')
  localStorage.removeItem('bb_customer_token')
}

export function addToCart(product, quantity = 1) {
  if (!product.in_stock || product.stock <= 0) {
    showToast(`${product.name} is currently out of stock.`, 'error')
    return false
  }
  const existing = store.cart.find((item) => item.product_id === product.id)
  const nextQty = (existing ? existing.quantity : 0) + quantity
  if (nextQty > product.stock) {
    showToast(`Only ${product.stock} unit(s) of ${product.name} available.`, 'error')
    return false
  }
  if (existing) {
    existing.quantity = nextQty
    existing.unit_price = product.discounted_price ?? product.price
  } else {
    store.cart.push({
      product_id: product.id,
      name: product.name,
      image_url: product.image_url,
      unit_price: product.discounted_price ?? product.price,
      quantity,
      stock: product.stock,
    })
  }
  persistCart()
  showToast(`Added ${product.name} to cart`)
  return true
}

export function updateCartQuantity(productId, quantity) {
  const idx = store.cart.findIndex((i) => i.product_id === productId)
  if (idx === -1) return
  if (quantity <= 0) {
    store.cart.splice(idx, 1)
  } else {
    const max = store.cart[idx].stock || 99
    store.cart[idx].quantity = Math.min(quantity, max)
  }
  persistCart()
}

export function removeFromCart(productId) {
  store.cart = store.cart.filter((i) => i.product_id !== productId)
  persistCart()
}

export function clearCart() {
  store.cart = []
  persistCart()
}

export function cartTotals() {
  const itemCount = store.cart.reduce((sum, i) => sum + i.quantity, 0)
  const subtotal = store.cart.reduce((sum, i) => sum + i.unit_price * i.quantity, 0)
  const deliveryFee = store.cart.length > 0 ? DELIVERY_FEE : 0
  return {
    itemCount,
    subtotal: Number(subtotal.toFixed(2)),
    deliveryFee,
    total: Number((subtotal + deliveryFee).toFixed(2)),
  }
}
