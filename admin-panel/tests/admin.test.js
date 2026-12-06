import { beforeEach, describe, expect, it } from 'vitest'

const mem = {}
globalThis.localStorage = {
  getItem: (k) => (k in mem ? mem[k] : null),
  setItem: (k, v) => { mem[k] = String(v) },
  removeItem: (k) => { delete mem[k] },
}
globalThis.fetch = async () => {
  throw new Error('Offline test mode')
}

const { adminApi } = await import('../src/services/adminApi.js')

describe('Admin Panel API & Validation (FR16-FR22)', () => {
  beforeEach(() => {
    delete mem.bb_admin_demo_db_v1
  })

  it('allows valid admin login and rejects invalid credentials (US15)', async () => {
    const res = await adminApi.login('admin', 'password')
    expect(res.admin.role).toBe('admin')
    await expect(adminApi.login('customer', 'wrong')).rejects.toThrow('Invalid admin credentials')
  })

  it('rejects negative product price (US18)', async () => {
    await expect(
      adminApi.createProduct({ name: 'Bad Item', category_id: 1, price: -50, stock: 10 })
    ).rejects.toThrow('non-negative')
  })

  it('prevents deleting category with assigned products (US17)', async () => {
    await expect(adminApi.deleteCategory(1)).rejects.toThrow('still assigned')
  })

  it('updates order status and inquiry responses (FR21, FR22)', async () => {
    const updatedOrder = await adminApi.updateOrderStatus(2, 'Out for Delivery')
    expect(updatedOrder.status).toBe('Out for Delivery')

    const updatedInq = await adminApi.respondInquiry(2, 'Yes, 10kg bags are available in store!')
    expect(updatedInq.status).toBe('Resolved')
  })
})
