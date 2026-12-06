<template>
  <div class="admin-container">
    <h1 class="page-heading">☰ Customer Inquiries</h1>

    <div class="inq-list">
      <div v-for="inq in inquiries" :key="inq.id" class="admin-card inq-card">
        <div class="inq-top">
          <div>
            <strong>{{ inq.name }}</strong> · <span>{{ inq.phone }}</span>
            <div class="inq-addr">{{ inq.address }}</div>
          </div>
          <span class="pill" :class="inq.status === 'Resolved' ? 'resolved' : 'pending'">
            {{ inq.status }}
          </span>
        </div>
        <p class="inq-msg">{{ inq.message }}</p>

        <div v-if="inq.admin_response" class="inq-reply-box">
          <strong>Admin Response:</strong> {{ inq.admin_response }}
        </div>

        <form class="reply-form" @submit.prevent="submitReply(inq)">
          <input
            v-model="replyDrafts[inq.id]"
            type="text"
            placeholder="Write a response to resolve this inquiry..."
            required
          />
          <button type="submit" class="btn-green">Send Response</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { adminApi, showToast } from '../services/adminApi'

const inquiries = ref([])
const replyDrafts = reactive({})

async function load() {
  inquiries.value = await adminApi.getInquiries()
}

async function submitReply(inq) {
  const text = (replyDrafts[inq.id] || '').trim()
  if (!text) return
  const updated = await adminApi.respondInquiry(inq.id, text)
  inq.admin_response = updated.admin_response
  inq.status = 'Resolved'
  replyDrafts[inq.id] = ''
  showToast('Inquiry response recorded!')
}

onMounted(load)
</script>

<style scoped>
.page-heading { margin: 0 0 16px; font-size: 1.5rem; }
.inq-list { display: flex; flex-direction: column; gap: 14px; }
.inq-card { padding: 18px; }
.inq-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
.inq-addr { color: var(--admin-muted); font-size: 0.86rem; }
.inq-msg { margin: 10px 0; line-height: 1.5; }
.inq-reply-box { background: var(--admin-mint); padding: 10px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 0.92rem; }
.reply-form { display: flex; gap: 10px; flex-wrap: wrap; }
.reply-form input { flex: 1; min-width: 220px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
.pill { padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 700; }
.pill.resolved { background: #dcfce7; color: #166534; }
.pill.pending { background: #fef3c7; color: #92400e; }
</style>
