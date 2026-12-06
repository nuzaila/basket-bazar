<template>
  <div class="admin-container">
    <div class="top-action-row">
      <h1 class="page-heading">☰ Manage Offers</h1>
      <button type="button" class="btn-red" @click="openCreate">+ Add Offers</button>
    </div>

    <div class="admin-card table-card">
      <div class="table-scroll">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Offer Name</th>
              <th>Discount</th>
              <th>Valid From</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="offer in promotions" :key="offer.id">
              <td><strong>{{ offer.offer_name }}</strong></td>
              <td>{{ Math.round(offer.discount_percent) }}%</td>
              <td>{{ offer.valid_from }}</td>
              <td>
                <span class="pill" :class="Number(offer.is_active) === 1 ? 'active' : 'inactive'">
                  {{ Number(offer.is_active) === 1 ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td>
                <button type="button" class="btn-link" @click="openEdit(offer)">Edit</button>
                <button type="button" class="btn-danger-link" @click="removeOffer(offer.id)">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Form -->
    <div v-if="showModal" class="modal-backdrop" @click.self="showModal = false">
      <div class="admin-card modal-box">
        <h2>{{ editingId ? 'Edit Offer' : 'Add New Offer' }}</h2>
        <div v-if="errorMsg" class="alert-error" style="margin-bottom: 10px">{{ errorMsg }}</div>
        <form class="modal-form" @submit.prevent="saveOffer">
          <label>
            Offer Name
            <input v-model="form.offer_name" type="text" required />
          </label>
          <label>
            Discount (%)
            <input v-model.number="form.discount_percent" type="number" min="1" max="95" required />
          </label>
          <label>
            Linked Product (optional)
            <select v-model="form.product_id">
              <option :value="null">-- Storewide / General Offer --</option>
              <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
          </label>
          <label>
            Valid From
            <input v-model="form.valid_from" type="date" required />
          </label>
          <label>
            Valid To
            <input v-model="form.valid_to" type="date" />
          </label>
          <label class="chk-row">
            <input v-model="form.is_active" type="checkbox" :true-value="1" :false-value="0" />
            Active Promotion
          </label>
          <div class="modal-btns">
            <button type="button" class="btn-cancel" @click="showModal = false">Cancel</button>
            <button type="submit" class="btn-green">Save Offer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { adminApi, showToast } from '../services/adminApi'

const promotions = ref([])
const products = ref([])
const showModal = ref(false)
const editingId = ref(null)
const errorMsg = ref('')

const form = reactive({
  offer_name: '',
  discount_percent: 10,
  product_id: null,
  valid_from: '2026-06-01',
  valid_to: '2026-12-31',
  is_active: 1,
})

async function load() {
  const [promos, prods] = await Promise.all([adminApi.getPromotions(), adminApi.getProducts()])
  promotions.value = promos
  products.value = prods
}

function openCreate() {
  editingId.value = null
  errorMsg.value = ''
  Object.assign(form, {
    offer_name: '',
    discount_percent: 10,
    product_id: null,
    valid_from: new Date().toISOString().slice(0, 10),
    valid_to: '2026-12-31',
    is_active: 1,
  })
  showModal.value = true
}

function openEdit(offer) {
  editingId.value = offer.id
  errorMsg.value = ''
  Object.assign(form, {
    offer_name: offer.offer_name,
    discount_percent: Number(offer.discount_percent),
    product_id: offer.product_id || null,
    valid_from: offer.valid_from,
    valid_to: offer.valid_to || '',
    is_active: Number(offer.is_active),
  })
  showModal.value = true
}

async function saveOffer() {
  errorMsg.value = ''
  try {
    if (editingId.value) {
      await adminApi.updatePromotion(editingId.value, { ...form })
      showToast('Offer updated!')
    } else {
      await adminApi.createPromotion({ ...form })
      showToast('New offer added!')
    }
    showModal.value = false
    await load()
  } catch (err) {
    errorMsg.value = err.message
  }
}

async function removeOffer(id) {
  await adminApi.deletePromotion(id)
  showToast('Offer deleted.')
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

.pill {
  padding: 3px 10px;
  border-radius: 999px;
  font-size: 0.8rem;
  font-weight: 700;
}

.pill.active {
  background: #dcfce7;
  color: #166534;
}

.pill.inactive {
  background: #fee2e2;
  color: #991b1b;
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
  max-width: 440px;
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
.modal-form select {
  padding: 9px 10px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
}

.chk-row {
  flex-direction: row !important;
  align-items: center;
  gap: 8px !important;
}

.modal-btns {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 8px;
}

.btn-cancel {
  background: #e5e7eb;
  border: none;
  border-radius: 6px;
  padding: 9px 14px;
  cursor: pointer;
}
</style>
