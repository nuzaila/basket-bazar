import { createRouter, createWebHistory } from 'vue-router'
import { adminStore } from '../services/adminApi'
import AdminLoginView from '../views/AdminLoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import ManageProductsView from '../views/ManageProductsView.vue'
import ManageOffersView from '../views/ManageOffersView.vue'
import ManageCategoriesView from '../views/ManageCategoriesView.vue'
import ManageOrdersView from '../views/ManageOrdersView.vue'
import ManageInquiriesView from '../views/ManageInquiriesView.vue'

const routes = [
  { path: '/login', name: 'admin-login', component: AdminLoginView, meta: { public: true } },
  { path: '/', name: 'dashboard', component: DashboardView },
  { path: '/products', name: 'manage-products', component: ManageProductsView },
  { path: '/offers', name: 'manage-offers', component: ManageOffersView },
  { path: '/categories', name: 'manage-categories', component: ManageCategoriesView },
  { path: '/orders', name: 'manage-orders', component: ManageOrdersView },
  { path: '/inquiries', name: 'manage-inquiries', component: ManageInquiriesView },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  if (!to.meta.public && !adminStore.token) {
    return '/login'
  }
  return true
})

export default router
