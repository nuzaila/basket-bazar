<template>
  <div class="admin-container">
    <div class="top-action-row">
      <h1 class="page-heading">☰ Manage Categories</h1>
      <button type="button" class="btn-green" @click="openCreate">+ Add Category</button>
    </div>

    <div v-if="warningMsg" class="alert-error" style="margin-bottom: 14px">{{ warningMsg }}</div>

    <div class="admin-card table-card">
      <table class="adm-table">
        <thead>
          <tr>
            <th>Category Name</th>
            <th>Assigned Products</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="cat in categories" :key="cat.id">
            <td><strong>{{ cat.name }}</strong></td>
            <td>{{ cat.item_count }} item(s)</td>
            <td>
              <button type="button" class="btn-link" @click="openEdit(cat)">Edit</button>
              <button type="button" class="btn-danger-link" @click="removeCategory(cat)">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="showModal" class="modal-backdrop" @click.self="showModal = false">
      <div class="admin-card modal-box">
        <h2>{{ editingId ? 'Edit Category' : 'Add Category' }}</h2>
        <form class="modal-form" @submit.prevent="saveCategory">
          <label>
            Category Name
            <input v-model="form.name" type="text" required />
          </label>
          <label>
            Description
            <input v-model="form.description" type="text" />
          </label>
          <div class="modal-btns">
            <button type="button" class="btn-cancel" @click="showModal = false">Cancel</button>
            <button type="submit" class="btn-green">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { adminApi, showToast } from '../services/adminApi'

const categories = ref([])
const warningMsg = ref('')
const showModal = ref(false)
const editingId = ref(null)
const form = reactive({ name: '', description: '' })

async function load() {
  categories.value = await adminApi.getCategories()
}

function openCreate() {
  editingId.value = null
  form.name = ''
  form.description = ''
  showModal.value = true
}

function openEdit(cat) {
  editingId.value = cat.id
  form.name = cat.name
  form.description = cat.description || ''
  showModal.value = true
}

async function saveCategory() {
  if (editingId.value) {
    await adminApi.updateCategory(editingId.value, { ...form })
    showToast('Category updated!')
  } else {
    await adminApi.createCategory({ ...form })
    showToast('Category created!')
  }
  showModal.value = false
  await load()
}

async function removeCategory(cat) {
  warningMsg.value = ''
  try {
    await adminApi.deleteCategory(cat.id)
    showToast('Category deleted.')
    await load()
  } catch (err) {
    warningMsg.value = err.message
  }
}

onMounted(load)
</script>

<style scoped>
.top-action-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}
.page-heading { margin: 0; font-size: 1.5rem; }
.table-card { overflow: hidden; }
.adm-table { width: 100%; border-collapse: collapse; }
.adm-table th { background: var(--admin-mint-table); text-align: left; padding: 12px 14px; }
.adm-table td { padding: 12px 14px; border-bottom: 1px solid #e5e7eb; background: #f9fafb; }
.modal-backdrop { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); display: grid; place-items: center; padding: 16px; z-index: 100; }
.modal-box { width: 100%; max-width: 400px; padding: 22px; }
.modal-form { display: flex; flex-direction: column; gap: 12px; }
.modal-form label { display: flex; flex-direction: column; gap: 4px; font-weight: 600; font-size: 0.9rem; }
.modal-form input { padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
.modal-btns { display: flex; justify-content: flex-end; gap: 10px; }
.btn-cancel { background: #e5e7eb; border: none; border-radius: 6px; padding: 9px 14px; cursor: pointer; }
</style>
