import { ALLOWED_CITIES, DELIVERY_FEE, SEED_CATEGORIES, SEED_ORDERS, SEED_PRODUCTS, SEED_PROMOTIONS } from './mockData'

export { ALLOWED_CITIES, DELIVERY_FEE }

const DEMO_DB_KEY = 'bb_customer_demo_db_v1'

function loadDemoDb() {
  const raw = localStorage.getItem(DEMO_DB_KEY)
  if (raw) {
    try {
      return JSON.parse(raw)
    } catch {
      // ignore corrupted demo state
    }
  }
  const initial = {
    customers: [
      { id: 1, name: 'Fernando', phone: '0771234567', email: 'fernando@example.com', password: 'password', address: '42 Main Street', city: 'Akkaraipattu' },
    ],
    products: JSON.parse(JSON.stringify(SEED_PRODUCTS)),
    orders: JSON.parse(JSON.stringify(SEED_ORDERS)),
    inquiries: [],
  }
  localStorage.setItem(DEMO_DB_KEY, JSON.stringify(initial))
  return initial
}

function saveDemoDb(db) {
  localStorage.setItem(DEMO_DB_KEY, JSON.stringify(db))
}

let offlineModeCallback = null
export function onOfflineModeChange(cb) {
  offlineModeCallback = cb
}

async function request(path, options = {}) {
  const token = localStorage.getItem('bb_customer_token')
  const headers = {
    'Content-Type': 'application/json',
    ...(options.headers || {}),
  }
  if (token) {
    headers.Authorization = `Bearer ${token}`
  }

  try {
    const res = await fetch(path, { ...options, headers })
    const contentType = res.headers.get('content-type') || ''
    if (!contentType.includes('application/json')) {
      throw new Error('BACKEND_UNAVAILABLE')
    }
    const data = await res.json()
    if (!res.ok) {
      const err = new Error(data.error || 'Request failed')
      err.status = res.status
      throw err
    }
    if (offlineModeCallback) offlineModeCallback(false)
    return { data, fromBackend: true }
  } catch (err) {
    if (err.status) {
      throw err
    }
    if (offlineModeCallback) offlineModeCallback(true)
    return { data: null, fromBackend: false }
  }
}

export const api = {
  async getCategories() {
    const { data, fromBackend } = await request('/api/categories')
    if (fromBackend) return data.categories
    return SEED_CATEGORIES
  },

  async getProducts(params = {}) {
    const qs = new URLSearchParams()
    if (params.category_id) qs.set('category_id', params.category_id)
    if (params.search) qs.set('search', params.search)
    if (params.sort) qs.set('sort', params.sort)
    if (params.offers_only) qs.set('offers_only', '1')
    const query = qs.toString() ? `?${qs.toString()}` : ''
    const { data, fromBackend } = await request(`/api/products${query}`)
    if (fromBackend) return data.products

    const db = loadDemoDb()
    let list = [...db.products]
    if (params.category_id) {
      list = list.filter((p) => p.category_id === Number(params.category_id))
    }
    if (params.search) {
      const s = params.search.toLowerCase()
      list = list.filter((p) => p.name.toLowerCase().includes(s) || p.subtitle.toLowerCase().includes(s) || p.description.toLowerCase().includes(s))
    }
    if (params.offers_only) {
      list = list.filter((p) => p.discount_percent > 0)
    }
    if (params.sort === 'price_asc') list.sort((a, b) => a.discounted_price - b.discounted_price)
    if (params.sort === 'price_desc') list.sort((a, b) => b.discounted_price - a.discounted_price)
    if (params.sort === 'name_asc') list.sort((a, b) => a.name.localeCompare(b.name))
    return list
  },

  async getProduct(id) {
    const { data, fromBackend } = await request(`/api/products/${id}`)
    if (fromBackend) return data.product
    const db = loadDemoDb()
    const found = db.products.find((p) => p.id === Number(id))
    if (!found) throw new Error('Product not found.')
    return found
  },

  async getPromotions() {
    const { data, fromBackend } = await request('/api/promotions')
    if (fromBackend) return data.promotions
    return SEED_PROMOTIONS
  },

  async login(identifier, password) {
    const { data, fromBackend } = await request('/api/auth/login', {
      method: 'POST',
      body: JSON.stringify({ identifier, password }),
    })
    if (fromBackend) return data

    const db = loadDemoDb()
    const user = db.customers.find(
      (c) => (c.email.toLowerCase() === identifier.trim().toLowerCase() || c.phone === identifier.trim()) && c.password === password
    )
    if (!user) throw new Error('Invalid email/phone number or password.')
    const { password: _, ...safeUser } = user
    return { token: `demo-customer-${user.id}`, user: safeUser, role: 'customer' }
  },

  async register(payload) {
    const { data, fromBackend } = await request('/api/auth/register', {
      method: 'POST',
      body: JSON.stringify(payload),
    })
    if (fromBackend) return data

    if (!ALLOWED_CITIES.includes(payload.city)) {
      throw new Error('Delivery is limited to Akkaraipattu, Addalaichenai, and Palamunai.')
    }
    const db = loadDemoDb()
    if (db.customers.some((c) => c.email.toLowerCase() === payload.email.toLowerCase() || c.phone === payload.phone)) {
      throw new Error('An account with this email or phone number already exists.')
    }
    const newUser = {
      id: db.customers.length + 1,
      name: payload.name,
      phone: payload.phone,
      email: payload.email.toLowerCase(),
      password: payload.password,
      address: payload.address || '',
      city: payload.city,
    }
    db.customers.push(newUser)
    saveDemoDb(db)
    const { password: _, ...safeUser } = newUser
    return { token: `demo-customer-${newUser.id}`, user: safeUser, role: 'customer' }
  },

  async forgotPassword(identifier, newPassword) {
    const { data, fromBackend } = await request('/api/auth/forgot-password', {
      method: 'POST',
      body: JSON.stringify({ identifier, new_password: newPassword }),
    })
    if (fromBackend) return data

    const db = loadDemoDb()
    const user = db.customers.find((c) => c.email.toLowerCase() === identifier.toLowerCase() || c.phone === identifier)
    if (!user) throw new Error('No account matched that email or phone number.')
    user.password = newPassword
    saveDemoDb(db)
    return { message: 'Password updated successfully.' }
  },

  async placeOrder(payload, customerId) {
    const { data, fromBackend } = await request('/api/orders', {
      method: 'POST',
      body: JSON.stringify(payload),
    })
    if (fromBackend) return data.order

    if (!ALLOWED_CITIES.includes(payload.city)) {
      throw new Error('Delivery is only available in Akkaraipattu, Addalaichenai, and Palamunai.')
    }
    const db = loadDemoDb()
    let subtotal = 0
    const orderItems = []
    for (const entry of payload.items) {
      const product = db.products.find((p) => p.id === entry.product_id)
      if (!product || product.stock < entry.quantity) {
        throw new Error(`Insufficient stock for ${product ? product.name : 'product'}.`)
      }
      const lineTotal = Number((product.discounted_price * entry.quantity).toFixed(2))
      subtotal += lineTotal
      product.stock -= entry.quantity
      product.in_stock = product.stock > 0
      orderItems.push({
        product_id: product.id,
        product_name: product.name,
        unit_price: product.discounted_price,
        quantity: entry.quantity,
        line_total: lineTotal,
      })
    }
    const nextNum = 32 + db.orders.length
    const order = {
      id: db.orders.length + 1,
      order_code: `#${String(nextNum).padStart(4, '0')}`,
      customer_id: customerId,
      full_name: payload.full_name,
      phone: payload.phone,
      address: payload.address,
      city: payload.city,
      payment_method: 'COD',
      subtotal: Number(subtotal.toFixed(2)),
      delivery_fee: DELIVERY_FEE,
      total: Number((subtotal + DELIVERY_FEE).toFixed(2)),
      status: 'Pending',
      created_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
      items: orderItems,
    }
    db.orders.unshift(order)
    saveDemoDb(db)
    return order
  },

  async getOrders(customerId) {
    const { data, fromBackend } = await request('/api/orders')
    if (fromBackend) return data.orders
    const db = loadDemoDb()
    return db.orders.filter((o) => o.customer_id === customerId)
  },

  async submitInquiry(payload) {
    const { data, fromBackend } = await request('/api/inquiries', {
      method: 'POST',
      body: JSON.stringify(payload),
    })
    if (fromBackend) return data

    const db = loadDemoDb()
    const inquiry = { id: db.inquiries.length + 1, ...payload, status: 'Pending', created_at: new Date().toISOString() }
    db.inquiries.push(inquiry)
    saveDemoDb(db)
    return { message: 'Your inquiry has been sent. Our team will get back to you soon!', inquiry }
  },
}
