<template>
  <div class="admin-container">
    <div class="top-action-row">
      <h1 class="page-heading">☰ Manage Products</h1>
      <button type="button" class="btn-green" @click="openCreate">+ Add New Product</button>
    </div>

    <div class="admin-card table-card">
      <div class="table-scroll">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Image</th>
              <th>Product Name</th>
              <th>Stock</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="prod in products" :key="prod.id">
              <td>
                <img :src="prod.image_url" :alt="prod.name" class="prod-thumb" />
              </td>
              <td>
                <div class="prod-name">{{ prod.name }}</div>
                <div class="prod-price">Rs. {{ Number(prod.price).toLocaleString() }}</div>
                <small class="prod-cat">{{ prod.category_name }}</small>
              </td>
              <td><strong>{{ prod.stock }}</strong></td>
              <td>
                <button type="button" class="btn-link" @click="openEdit(prod)">Edit</button>
                <button type="button" class="btn-danger-link" @click="removeProduct(prod.id)">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="modal-backdrop" @click.self="showModal = false">
      <div class="admin-card modal-box">
        <h2>{{ editingId ? 'Edit Product' : 'Add New Product' }}</h2>
        <div v-if="errorMsg" class="alert-error" style="margin-bottom: 10px">{{ errorMsg }}</div>
        <form class="modal-form" @submit.prevent="saveProduct">
          <label>
            Product Name
            <input v-model="form.name" type="text" required />
          </label>
          <label>
            Category
            <select v-model.number="form.category_id" required>
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </label>
          <label>
            Price (Rs.)
            <input v-model.number="form.price" type="number" step="0.01" required />
          </label>
          <label>
            Stock Quantity
            <input v-model.number="form.stock" type="number" required />
          </label>
          <label>
            Description
            <textarea v-model="form.description" rows="2"></textarea>
          </label>
          <label>
            Image Path
            <input v-model="form.image_url" type="text" />
          </label>
          <div class="modal-btns">
            <button type="button" class="btn-cancel" @click="showModal = false">Cancel</button>
            <button type="submit" class="btn-green">Save Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref, watch } from 'vue'
import { adminApi, adminStore, showToast } from '../services/adminApi'

const products = ref([])
const categories = ref([])
const showModal = ref(false)
const editingId = ref(null)
const errorMsg = ref('')

const form = reactive({
  name: '',
  category_id: 1,
  price: 100,
  stock: 50,
  description: '',
  image_url: '/images/products/rice.svg',
})

async function load() {
  const [prods, cats] = await Promise.all([
    adminApi.getProducts(adminStore.searchQuery),
    adminApi.getCategories(),
  ])
  products.value = prods
  categories.value = cats
}

watch(() => adminStore.searchQuery, load)

function openCreate() {
  editingId.value = null
  errorMsg.value = ''
  Object.assign(form, {
    name: '',
    category_id: categories.value[0]?.id || 1,
    price: 100,
    stock: 25,
    description: 'Fresh quality product at Basket Bazaar.',
    image_url: '/images/products/rice.svg',
  })
  showModal.value = true
}

function openEdit(prod) {
  editingId.value = prod.id
  errorMsg.value = ''
  Object.assign(form, {
    name: prod.name,
    category_id: prod.category_id,
    price: Number(prod.price),
    stock: Number(prod.stock),
    description: prod.description || '',
    image_url: prod.image_url || '/images/products/rice.svg',
  })
  showModal.value = true
}

async function saveProduct() {
  errorMsg.value = ''
  if (Number(form.price) < 0 || Number(form.stock) < 0) {
    errorMsg.value = 'Invalid price or stock: values cannot be negative (US18).'
    return
  }
  try {
    if (editingId.value) {
      await adminApi.updateProduct(editingId.value, { ...form })
      showToast('Product updated!')
    } else {
      await adminApi.createProduct({ ...form })
      showToast('Product created!')
    }
    showModal.value = false
    await load()
  } catch (err) {
    errorMsg.value = err.message
  }
}

async function removeProduct(id) {
  await adminApi.deleteProduct(id)
  showToast('Product removed.')
  await load()
}

onMounted(load)
</script>

<style scoped>
.top-action-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  gap: 12px;
}

.page-heading {
  margin: 0;
  font-size: 1.5rem;
}

.table-card {
  overflow: hidden;
}

.table-scroll {
  overflow-x: auto;
}

.adm-table {
  width: 100%;
  border-collapse: collapse;
}

.adm-table th {
  background: var(--admin-mint-table);
  text-align: left;
  padding: 12px 14px;
}

.adm-table td {
  padding: 12px 14px;
  border-bottom: 1px solid #e5e7eb;
  background: #f9fafb;
}

.prod-thumb {
  width: 48px;
  height: 48px;
  object-fit: contain;
  border-radius: 6px;
  background: #ffffff;
}

.prod-name {
  font-weight: 700;
}

.prod-price {
  color: var(--admin-green);
  font-weight: 600;
  font-size: 0.9rem;
}

.prod-cat {
  color: var(--admin-muted);
}

.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.45);
  display: grid;
  place-items: center;
  padding: 16px;
  z-index: 100;
}

.modal-box {
  width: 100%;
  max-width: 450px;
  padding: 22px;
}

.modal-box h2 {
  margin: 0 0 14px;
}

.modal-form {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.modal-form label {
  display: flex;
  flex-direction: column;
  gap: 4px;
  font-weight: 600;
  font-size: 0.9rem;
}

.modal-form input,
.modal-form select,
.modal-form textarea {
  padding: 9px 10px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  font-family: inherit;
}

.modal-btns {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.btn-cancel {
  background: #e5e7eb;
  border: none;
  border-radius: 6px;
  padding: 9px 14px;
  cursor: pointer;
}
</style>
