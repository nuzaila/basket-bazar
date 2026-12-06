import { beforeEach, describe, expect, it } from 'vitest'

// Simple localStorage mock for Node Vitest environment
const mem = {}
globalThis.localStorage = {
  getItem: (k) => (k in mem ? mem[k] : null),
  setItem: (k, v) => { mem[k] = String(v) },
  removeItem: (k) => { delete mem[k] },
}

const { addToCart, updateCartQuantity, removeFromCart, clearCart, cartTotals, store } = await import('../src/stores/store.js')
const { ALLOWED_CITIES, SEED_PRODUCTS } = await import('../src/services/mockData.js')

describe('Customer Store & Requirements', () => {
  beforeEach(() => {
    clearCart()
  })

  it('adds available products to cart and computes subtotal + Rs. 100 delivery fee', () => {
    const apple = SEED_PRODUCTS.find((p) => p.name === 'Apple')
    const chocolate = SEED_PRODUCTS.find((p) => p.name === 'Chocolate')
    expect(addToCart(apple, 1)).toBe(true)
    expect(addToCart(chocolate, 1)).toBe(true)

    const totals = cartTotals()
    expect(totals.itemCount).toBe(2)
    expect(totals.subtotal).toBe(350)
    expect(totals.deliveryFee).toBe(100)
    expect(totals.total).toBe(450)
  })

  it('prevents adding out-of-stock products (UC06 exception flow)', () => {
    const oosProduct = { id: 999, name: 'Out Item', price: 100, stock: 0, in_stock: false }
    expect(addToCart(oosProduct, 1)).toBe(false)
    expect(store.cart.length).toBe(0)
  })

  it('updates and removes cart items (FR08)', () => {
    const apple = SEED_PRODUCTS.find((p) => p.name === 'Apple')
    addToCart(apple, 1)
    updateCartQuantity(apple.id, 3)
    expect(store.cart[0].quantity).toBe(3)
    removeFromCart(apple.id)
    expect(store.cart.length).toBe(0)
  })

  it('enforces the 3 allowed delivery towns (FR10)', () => {
    expect(ALLOWED_CITIES).toEqual(['Akkaraipattu', 'Addalaichenai', 'Palamunai'])
    expect(ALLOWED_CITIES.includes('Colombo')).toBe(false)
  })
})
