import test from 'node:test'
import assert from 'node:assert/strict'
import fs from 'node:fs'
import path from 'node:path'

const rootDir = path.resolve(import.meta.dirname, '..', '..')

test('SQL schema defines all 10 required tables', () => {
  const sql = fs.readFileSync(path.join(rootDir, 'backend-database', 'database', 'basket_bazar.sql'), 'utf8')
  const requiredTables = [
    'customer',
    'admin',
    'category',
    'product',
    'promotion',
    'cart',
    'cartitem',
    'order',
    'orderitem',
    'inquiry',
  ]
  for (const tbl of requiredTables) {
    assert.match(sql, new RegExp(`CREATE TABLE \`${tbl}\``), `Missing table ${tbl}`)
  }
})

test('CodeIgniter Routes and Standalone Router expose core REST endpoints', () => {
  const routes = fs.readFileSync(path.join(rootDir, 'backend-database', 'app', 'Config', 'Routes.php'), 'utf8')
  const router = fs.readFileSync(path.join(rootDir, 'backend-database', 'app', 'Standalone', 'Router.php'), 'utf8')

  const endpoints = [
    'auth/register',
    'auth/login',
    'admin/login',
    'admin/dashboard',
    'categories',
    'products',
    'promotions',
    'cart',
    'orders',
    'inquiries',
  ]
  for (const ep of endpoints) {
    assert.ok(routes.includes(ep), `Routes.php missing ${ep}`)
    assert.ok(router.includes(ep), `Router.php missing ${ep}`)
  }
})

test('Both Vite apps configure /api and /backend proxy to localhost:8080', () => {
  for (const appDir of ['frontend-customer', 'admin-panel']) {
    const viteCfg = fs.readFileSync(path.join(rootDir, appDir, 'vite.config.js'), 'utf8')
    assert.ok(viteCfg.includes("'/api'"), `${appDir} missing /api proxy`)
    assert.ok(viteCfg.includes("'/backend'"), `${appDir} missing /backend proxy`)
    assert.ok(viteCfg.includes('http://localhost:8080'), `${appDir} proxy target must be http://localhost:8080`)
  }
})

test('Customer frontend implements all 8 wireframe screens + account history', () => {
  const viewsDir = path.join(rootDir, 'frontend-customer', 'src', 'views')
  const expected = [
    'LoginView.vue',
    'HomeView.vue',
    'CategoryView.vue',
    'OffersView.vue',
    'ProductDetailView.vue',
    'CartView.vue',
    'OrderConfirmationView.vue',
    'AboutView.vue',
    'ContactView.vue',
    'AccountView.vue',
  ]
  for (const file of expected) {
    assert.ok(fs.existsSync(path.join(viewsDir, file)), `Missing customer view ${file}`)
  }
})

test('Admin panel implements all 4 wireframe screens + categories/orders/inquiries', () => {
  const viewsDir = path.join(rootDir, 'admin-panel', 'src', 'views')
  const expected = [
    'AdminLoginView.vue',
    'DashboardView.vue',
    'ManageOffersView.vue',
    'ManageProductsView.vue',
    'ManageCategoriesView.vue',
    'ManageOrdersView.vue',
    'ManageInquiriesView.vue',
  ]
  for (const file of expected) {
    assert.ok(fs.existsSync(path.join(viewsDir, file)), `Missing admin view ${file}`)
  }
})
