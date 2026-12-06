import { reactive } from 'vue'

const DEMO_ADMIN_KEY = 'bb_admin_demo_db_v1'

const SEED_ADMIN_DB = {
  categories: [
    { id: 1, name: 'Groceries', slug: 'groceries', image_url: '/images/categories/groceries.svg', description: 'Everyday grains, tea, rice, and pantry staples' },
    { id: 2, name: 'Fruits & Veg', slug: 'fruits-veg', image_url: '/images/categories/fruits-veg.svg', description: 'Fresh local and imported fruits and vegetables' },
    { id: 3, name: 'Beverages', slug: 'beverages', image_url: '/images/categories/beverages.svg', description: 'Soft drinks, juices, tea, and bottled water' },
    { id: 4, name: 'Household', slug: 'household', image_url: '/images/categories/household.svg', description: 'Cleaning supplies and kitchen essentials' },
    { id: 5, name: 'Personal Care', slug: 'personal-care', image_url: '/images/categories/personal-care.svg', description: 'Soaps, shampoos, and hygiene products' },
    { id: 6, name: 'Snacks', slug: 'snacks', image_url: '/images/categories/snacks.svg', description: 'Chocolates, biscuits, and bakery treats' },
    { id: 7, name: 'Dairy & Eggs', slug: 'dairy-eggs', image_url: '/images/categories/dairy-eggs.svg', description: 'Fresh milk, cheese, yoghurt, and farm eggs' },
  ],
  products: [
    { id: 12, category_id: 1, category_name: 'Groceries', name: 'Kiri Samba Rice 5kg', subtitle: 'Premium Kiri Samba', description: 'Aromatic Sri Lankan Kiri Samba rice, 5kg pack.', price: 1450, stock: 120, image_url: '/images/products/rice.svg' },
    { id: 13, category_id: 7, category_name: 'Dairy & Eggs', name: 'Fresh Milk 1L', subtitle: 'Daily Dairy Milk', description: 'Farm-fresh pasteurized milk 1L bottle.', price: 380, stock: 86, image_url: '/images/products/fresh-milk.svg' },
    { id: 14, category_id: 1, category_name: 'Groceries', name: 'Ambul Bananas 1Kg', subtitle: 'Fresh Farm Bananas', description: 'Naturally ripened sweet Ambul bananas, 1Kg.', price: 290, stock: 45, image_url: '/images/products/bananas.svg' },
    { id: 15, category_id: 1, category_name: 'Groceries', name: 'Tomatoes 500g', subtitle: 'Ripe Red Tomatoes', description: 'Fresh garden tomatoes, 500g pack.', price: 220, stock: 64, image_url: '/images/products/tomatoes.svg' },
    { id: 16, category_id: 6, category_name: 'Snacks', name: 'Sandwich Bread', subtitle: 'Soft White Loaf', description: 'Freshly baked soft sandwich bread loaf.', price: 190, stock: 38, image_url: '/images/products/bread.svg' },
    { id: 1, category_id: 2, category_name: 'Fruits & Veg', name: 'Apple', subtitle: 'Apple - Red', description: 'Sweet, Juicy apple, Picked fresh', price: 150, stock: 75, image_url: '/images/products/apple.svg' },
    { id: 5, category_id: 2, category_name: 'Fruits & Veg', name: 'Watermelon', subtitle: 'Sweet Red Watermelon', description: 'Crisp hydrating red watermelon.', price: 130, stock: 52, image_url: '/images/products/watermelon.svg' },
    { id: 10, category_id: 7, category_name: 'Dairy & Eggs', name: 'Ambewala Milk', subtitle: '1L UHT Fresh Milk', description: 'Pure Ambewela full cream fresh milk.', price: 600, stock: 86, image_url: '/images/products/ambewala-milk.svg' },
    { id: 11, category_id: 1, category_name: 'Groceries', name: 'Watawala Tea', subtitle: 'Watawala Kahata 400g', description: 'Rich Ceylon black tea blend.', price: 610, stock: 70, image_url: '/images/products/watawala-tea.svg' },
  ],
  promotions: [
    { id: 4, offer_name: 'Summer Fresh', product_id: 1, discount_percent: 10, valid_from: '2026-06-01', valid_to: '2026-12-31', is_active: 1 },
    { id: 5, offer_name: 'Weekend Sale', product_id: 12, discount_percent: 15, valid_from: '2026-07-15', valid_to: '2026-12-31', is_active: 1 },
    { id: 6, offer_name: 'Mega Sale', product_id: 13, discount_percent: 25, valid_from: '2026-08-05', valid_to: '2026-12-31', is_active: 1 },
    { id: 7, offer_name: 'Combo Offer', product_id: 16, discount_percent: 20, valid_from: '2026-09-15', valid_to: '2026-12-31', is_active: 1 },
    { id: 8, offer_name: 'Anniversary Sale', product_id: 14, discount_percent: 50, valid_from: '2026-10-20', valid_to: '2026-12-31', is_active: 1 },
    { id: 9, offer_name: 'Student Offer', product_id: 15, discount_percent: 75, valid_from: '2026-12-15', valid_to: '2027-01-31', is_active: 1 },
  ],
  orders: [
    { id: 2, order_code: '#0123', full_name: 'Fernando', phone: '0771234567', address: '42 Main Street', city: 'Akkaraipattu', total: 500, status: 'Pending', created_at: '2026-10-08 09:00:00', items: [{ product_name: 'Chocolate', quantity: 2, line_total: 400 }] },
    { id: 3, order_code: '#0125', full_name: 'Ashna', phone: '0772345678', address: '18 Mosque Road', city: 'Addalaichenai', total: 250, status: 'Shipped', created_at: '2026-10-08 10:15:00', items: [{ product_name: 'Apple', quantity: 1, line_total: 150 }] },
    { id: 4, order_code: '#0128', full_name: 'Kavya', phone: '0773456789', address: '07 Beach Road', city: 'Palamunai', total: 630, status: 'Delivered', created_at: '2026-10-08 11:30:00', items: [{ product_name: 'Tomatoes 500g', quantity: 1, line_total: 220 }] },
    { id: 5, order_code: '#0129', full_name: 'Risvy', phone: '0774567890', address: '55 Pottuvil Road', city: 'Akkaraipattu', total: 580, status: 'Pending', created_at: '2026-10-08 12:10:00', items: [{ product_name: 'Orange Juice 1L', quantity: 1, line_total: 480 }] },
  ],
  inquiries: [
    { id: 1, name: 'Amina Farook', address: '12 College Road, Akkaraipattu', phone: '0778899001', message: 'Do you deliver fresh vegetables to Addalaichenai in the evening?', admin_response: 'Yes! We deliver daily from 7am to 12am across Akkaraipattu, Addalaichenai, and Palamunai.', status: 'Resolved', created_at: '2026-10-07 14:00:00' },
    { id: 2, name: 'Sajith Kumar', address: '24 Main Road, Palamunai', phone: '0765544332', message: 'Can I order 10kg Kiri Samba rice bags for a family event?', admin_response: '', status: 'Pending', created_at: '2026-10-08 09:45:00' },
  ],
  customersCount: 4,
}

function loadDemo() {
  const raw = localStorage.getItem(DEMO_ADMIN_KEY)
  if (raw) {
    try {
      return JSON.parse(raw)
    } catch {
      // ignore
    }
  }
  localStorage.setItem(DEMO_ADMIN_KEY, JSON.stringify(SEED_ADMIN_DB))
  return JSON.parse(JSON.stringify(SEED_ADMIN_DB))
}

function saveDemo(db) {
  localStorage.setItem(DEMO_ADMIN_KEY, JSON.stringify(db))
}

export const adminStore = reactive({
  admin: (() => {
    try {
      return JSON.parse(localStorage.getItem('bb_admin_user') || 'null')
    } catch {
      return null
    }
  })(),
  token: localStorage.getItem('bb_admin_token') || '',
  searchQuery: '',
  isOfflineDemo: false,
  toast: null,
})

export function showToast(message, type = 'success') {
  adminStore.toast = { message, type }
  setTimeout(() => {
    if (adminStore.toast?.message === message) adminStore.toast = null
  }, 3000)
}

export function setAdminAuth(admin, token) {
  adminStore.admin = admin
  adminStore.token = token
  localStorage.setItem('bb_admin_user', JSON.stringify(admin))
  localStorage.setItem('bb_admin_token', token)
}

export function clearAdminAuth() {
  adminStore.admin = null
  adminStore.token = ''
  localStorage.removeItem('bb_admin_user')
  localStorage.removeItem('bb_admin_token')
}

async function req(path, options = {}) {
  const headers = {
    'Content-Type': 'application/json',
    ...(options.headers || {}),
  }
  if (adminStore.token) {
    headers.Authorization = `Bearer ${adminStore.token}`
  }

  try {
    const res = await fetch(path, { ...options, headers })
    const ct = res.headers.get('content-type') || ''
    if (!ct.includes('application/json')) throw new Error('BACKEND_OFFLINE')
    const data = await res.json()
    if (!res.ok) {
      const err = new Error(data.error || 'Request failed')
      err.status = res.status
      throw err
    }
    adminStore.isOfflineDemo = false
    return { data, fromBackend: true }
  } catch (err) {
    if (err.status) throw err
    adminStore.isOfflineDemo = true
    return { data: null, fromBackend: false }
  }
}

export const adminApi = {
  async login(username, password) {
    const { data, fromBackend } = await req('/api/admin/login', {
      method: 'POST',
      body: JSON.stringify({ username, password }),
    })
    if (fromBackend) return data

    if (username.trim().toLowerCase() === 'admin' && password === 'password') {
      return {
        token: 'demo-admin-token',
        admin: { id: 1, username: 'admin', name: 'Basket Bazaar Manager', email: 'admin@basketbazaar.lk', role: 'admin' },
      }
    }
    throw new Error('Invalid admin credentials.')
  },

  async getDashboard() {
    const { data, fromBackend } = await req('/api/admin/dashboard')
    if (fromBackend) return data
    const db = loadDemo()
    return {
      stats: {
        products: db.products.length,
        offers: db.promotions.filter((p) => Number(p.is_active) === 1).length,
        orders: db.orders.length,
        customers: db.customersCount,
      },
      recent_orders: db.orders,
    }
  },

  async getProducts(search = '') {
    const qs = search ? `?search=${encodeURIComponent(search)}` : ''
    const { data, fromBackend } = await req(`/api/products${qs}`)
    if (fromBackend) return data.products
    const db = loadDemo()
    if (!search) return db.products
    const s = search.toLowerCase()
    return db.products.filter((p) => p.name.toLowerCase().includes(s))
  },

  async createProduct(payload) {
    if (Number(payload.price) < 0 || Number(payload.stock) < 0) {
      throw new Error('Price and stock must be non-negative numbers.')
    }
    const { data, fromBackend } = await req('/api/products', { method: 'POST', body: JSON.stringify(payload) })
    if (fromBackend) return data.product
    const db = loadDemo()
    const cat = db.categories.find((c) => c.id === Number(payload.category_id))
    const nextId = Math.max(0, ...db.products.map((p) => p.id)) + 1
    const created = {
      ...payload,
      id: nextId,
      price: Number(payload.price),
      stock: Number(payload.stock),
      category_name: cat ? cat.name : 'Groceries',
      image_url: payload.image_url || '/images/products/rice.svg',
    }
    db.products.unshift(created)
    saveDemo(db)
    return created
  },

  async updateProduct(id, payload) {
    if (Number(payload.price) < 0 || Number(payload.stock) < 0) {
      throw new Error('Price and stock must be non-negative numbers.')
    }
    const { data, fromBackend } = await req(`/api/products/${id}`, { method: 'PUT', body: JSON.stringify(payload) })
    if (fromBackend) return data.product
    const db = loadDemo()
    const idx = db.products.findIndex((p) => p.id === Number(id))
    if (idx === -1) throw new Error('Product not found.')
    const cat = db.categories.find((c) => c.id === Number(payload.category_id))
    db.products[idx] = {
      ...db.products[idx],
      ...payload,
      price: Number(payload.price),
      stock: Number(payload.stock),
      category_name: cat ? cat.name : db.products[idx].category_name,
    }
    saveDemo(db)
    return db.products[idx]
  },

  async deleteProduct(id) {
    const { fromBackend } = await req(`/api/products/${id}`, { method: 'DELETE' })
    if (fromBackend) return
    const db = loadDemo()
    db.products = db.products.filter((p) => p.id !== Number(id))
    saveDemo(db)
  },

  async getCategories() {
    const { data, fromBackend } = await req('/api/categories')
    if (fromBackend) return data.categories
    const db = loadDemo()
    return db.categories.map((c) => ({
      ...c,
      item_count: db.products.filter((p) => p.category_id === c.id).length,
    }))
  },

  async createCategory(payload) {
    const { data, fromBackend } = await req('/api/categories', { method: 'POST', body: JSON.stringify(payload) })
    if (fromBackend) return data.category
    const db = loadDemo()
    const nextId = Math.max(0, ...db.categories.map((c) => c.id)) + 1
    const created = { id: nextId, ...payload, slug: payload.name.toLowerCase().replace(/[^a-z0-9]+/g, '-'), item_count: 0 }
    db.categories.push(created)
    saveDemo(db)
    return created
  },

  async updateCategory(id, payload) {
    const { data, fromBackend } = await req(`/api/categories/${id}`, { method: 'PUT', body: JSON.stringify(payload) })
    if (fromBackend) return data.category
    const db = loadDemo()
    const idx = db.categories.findIndex((c) => c.id === Number(id))
    if (idx !== -1) db.categories[idx] = { ...db.categories[idx], ...payload }
    saveDemo(db)
    return db.categories[idx]
  },

  async deleteCategory(id) {
    const { fromBackend } = await req(`/api/categories/${id}`, { method: 'DELETE' })
    if (fromBackend) return
    const db = loadDemo()
    const assigned = db.products.filter((p) => p.category_id === Number(id)).length
    if (assigned > 0) {
      throw new Error(`Cannot delete category: ${assigned} product(s) are still assigned to it.`)
    }
    db.categories = db.categories.filter((c) => c.id !== Number(id))
    saveDemo(db)
  },

  async getPromotions() {
    const { data, fromBackend } = await req('/api/promotions?all=1')
    if (fromBackend) return data.promotions
    return loadDemo().promotions
  },

  async createPromotion(payload) {
    const { data, fromBackend } = await req('/api/promotions', { method: 'POST', body: JSON.stringify(payload) })
    if (fromBackend) return data.promotion
    const db = loadDemo()
    const nextId = Math.max(0, ...db.promotions.map((p) => p.id)) + 1
    const created = { id: nextId, ...payload, discount_percent: Number(payload.discount_percent) }
    db.promotions.push(created)
    saveDemo(db)
    return created
  },

  async updatePromotion(id, payload) {
    const { data, fromBackend } = await req(`/api/promotions/${id}`, { method: 'PUT', body: JSON.stringify(payload) })
    if (fromBackend) return data.promotion
    const db = loadDemo()
    const idx = db.promotions.findIndex((p) => p.id === Number(id))
    if (idx !== -1) db.promotions[idx] = { ...db.promotions[idx], ...payload, discount_percent: Number(payload.discount_percent) }
    saveDemo(db)
    return db.promotions[idx]
  },

  async deletePromotion(id) {
    const { fromBackend } = await req(`/api/promotions/${id}`, { method: 'DELETE' })
    if (fromBackend) return
    const db = loadDemo()
    db.promotions = db.promotions.filter((p) => p.id !== Number(id))
    saveDemo(db)
  },

  async getOrders() {
    const { data, fromBackend } = await req('/api/orders')
    if (fromBackend) return data.orders
    return loadDemo().orders
  },

  async updateOrderStatus(id, status) {
    const { data, fromBackend } = await req(`/api/orders/${id}/status`, {
      method: 'PUT',
      body: JSON.stringify({ status }),
    })
    if (fromBackend) return data.order
    const db = loadDemo()
    const order = db.orders.find((o) => o.id === Number(id))
    if (order) order.status = status
    saveDemo(db)
    return order
  },

  async getInquiries() {
    const { data, fromBackend } = await req('/api/inquiries')
    if (fromBackend) return data.inquiries
    return loadDemo().inquiries
  },

  async respondInquiry(id, adminResponse) {
    const { data, fromBackend } = await req(`/api/inquiries/${id}/respond`, {
      method: 'PUT',
      body: JSON.stringify({ admin_response: adminResponse }),
    })
    if (fromBackend) return data.inquiry
    const db = loadDemo()
    const inq = db.inquiries.find((i) => i.id === Number(id))
    if (inq) {
      inq.admin_response = adminResponse
      inq.status = 'Resolved'
    }
    saveDemo(db)
    return inq
  },
}
