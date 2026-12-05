<template>
  <div class="page-container">
    <div class="contact-top">
      <div>
        <h1 class="contact-title">Contact us</h1>
        <p class="contact-sub">Have a question about products, offers, or delivery? Send us a message!</p>
      </div>
      <img src="/images/hero-cart.svg" alt="Basket Bazaar cart" class="contact-hero-img" />
    </div>

    <!-- SEND US A MESSAGE (Figure B.8) -->
    <section class="card contact-form-card">
      <h2>SEND US A MESSAGE</h2>

      <div v-if="successMsg" class="alert-success" style="margin-bottom: 12px">{{ successMsg }}</div>
      <div v-if="errorMsg" class="alert-error" style="margin-bottom: 12px">{{ errorMsg }}</div>

      <form class="msg-form" @submit.prevent="sendInquiry">
        <input v-model="form.name" type="text" placeholder="Enter Your Name" required />
        <input v-model="form.address" type="text" placeholder="Enter Your Address" />
        <input v-model="form.phone" type="tel" placeholder="Enter Your Phone Number" required />
        <textarea v-model="form.message" rows="4" placeholder="Type your message here....." required></textarea>
        <div class="send-row">
          <button type="submit" class="btn-primary send-btn" :disabled="submitting">
            {{ submitting ? 'Sending...' : 'Send' }}
          </button>
        </div>
      </form>
    </section>

    <!-- Contact Info Box -->
    <section class="card info-card">
      <h2>Contact Info</h2>
      <div class="info-grid">
        <div class="info-item">
          <span class="info-icon">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11z" />
              <circle cx="12" cy="10" r="2.5" />
            </svg>
          </span>
          <div class="info-pill">
            6V82+VCQ BASKET BAZAAR, POTTUVIL ROAD, Akkaraipattu
          </div>
        </div>

        <div class="info-item">
          <span class="info-icon">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9" />
              <path d="M12 7v5l3 2" />
            </svg>
          </span>
          <div class="info-pill">7am to 12am</div>
        </div>

        <div class="info-item">
          <span class="info-icon">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7A2 2 0 0 1 22 16.9z" />
            </svg>
          </span>
          <a href="tel:0776651516" class="info-pill">0776651516</a>
        </div>

        <div class="info-item map-cta-wrap">
          <a
            href="https://www.google.com/maps/search/?api=1&query=6V82%2BVCQ+BASKET+BAZAAR+POTTUVIL+ROAD+Akkaraipattu"
            target="_blank"
            rel="noopener"
            class="map-btn"
          >
            View on Google Maps
          </a>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { api } from '../services/api'

const form = reactive({
  name: '',
  address: '',
  phone: '',
  message: '',
})
const submitting = ref(false)
const successMsg = ref('')
const errorMsg = ref('')

async function sendInquiry() {
  successMsg.value = ''
  errorMsg.value = ''
  submitting.value = true
  try {
    const res = await api.submitInquiry({
      name: form.name.trim(),
      address: form.address.trim(),
      phone: form.phone.trim(),
      message: form.message.trim(),
    })
    successMsg.value = res.message || 'Your inquiry has been sent!'
    form.name = ''
    form.address = ''
    form.phone = ''
    form.message = ''
  } catch (err) {
    errorMsg.value = err.message || 'Failed to submit inquiry.'
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.contact-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 18px;
}

.contact-title {
  margin: 0 0 6px;
  color: var(--bb-green);
}

.contact-sub {
  margin: 0;
  color: var(--bb-muted);
}

.contact-hero-img {
  width: 170px;
  border-radius: 10px;
}

.contact-form-card,
.info-card {
  padding: 22px;
  margin-bottom: 20px;
}

.contact-form-card h2,
.info-card h2 {
  margin: 0 0 14px;
  font-size: 1.05rem;
}

.msg-form {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.msg-form input,
.msg-form textarea {
  width: 100%;
  padding: 11px 14px;
  border: none;
  border-radius: 6px;
  background: var(--bb-input-bg);
  font-family: inherit;
  font-size: 0.94rem;
}

.send-row {
  display: flex;
  justify-content: flex-end;
}

.send-btn {
  min-width: 120px;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 14px;
  align-items: center;
}

.info-item {
  display: flex;
  align-items: center;
  gap: 10px;
}

.info-icon {
  color: var(--bb-green);
  flex-shrink: 0;
}

.info-pill {
  background: var(--bb-green-soft);
  border: 1px solid #cce7b6;
  border-radius: 8px;
  padding: 10px 14px;
  font-weight: 600;
  font-size: 0.9rem;
}

.map-cta-wrap {
  justify-content: flex-start;
}

.map-btn {
  background: var(--bb-green-soft);
  color: #111827;
  border: 1.5px solid var(--bb-green);
  padding: 10px 18px;
  border-radius: 8px;
  font-weight: 700;
  font-size: 0.92rem;
}

.map-btn:hover {
  background: var(--bb-green);
  color: #ffffff;
}

@media (max-width: 600px) {
  .contact-hero-img {
    display: none;
  }
}
</style>
