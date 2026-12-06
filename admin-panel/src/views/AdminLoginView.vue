<template>
  <div class="admin-container login-wrap">
    <div class="admin-card login-card">
      <div class="lock-badge">🔓</div>
      <h1>Admin Login</h1>
      <p class="sub">Sign in to manage Basket Bazar</p>

      <div v-if="errorMsg" class="alert-error" style="margin-bottom: 12px">{{ errorMsg }}</div>
      <div v-if="forgotNote" class="alert-success" style="margin-bottom: 12px">{{ forgotNote }}</div>

      <form class="login-form" @submit.prevent="submit">
        <label class="lbl">
          User name
          <input v-model="username" type="text" placeholder="Enter Username" required />
        </label>

        <label class="lbl">
          Password
          <div class="pass-wrap">
            <input v-model="password" :type="showPass ? 'text' : 'password'" placeholder="Enter Password" required />
            <button type="button" class="eye-btn" @click="showPass = !showPass">
              {{ showPass ? '🙈' : '👁️' }}
            </button>
          </div>
        </label>

        <button type="submit" class="login-btn" :disabled="loading">
          {{ loading ? 'Logging in...' : 'Login' }}
        </button>
      </form>

      <button type="button" class="forgot-link" @click="forgotNote = 'Contact system administrator (admin@basketbazaar.lk) to reset admin credentials.'">
        Forgot Password ?
      </button>

      <p class="demo-creds">Demo Admin: <code>admin</code> / <code>password</code></p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { adminApi, setAdminAuth, showToast } from '../services/adminApi'

const router = useRouter()
const username = ref('')
const password = ref('')
const showPass = ref(false)
const loading = ref(false)
const errorMsg = ref('')
const forgotNote = ref('')

async function submit() {
  errorMsg.value = ''
  loading.value = true
  try {
    const res = await adminApi.login(username.value, password.value)
    setAdminAuth(res.admin, res.token)
    showToast(`Welcome, ${res.admin.name}!`)
    router.push('/')
  } catch (err) {
    errorMsg.value = err.message || 'Invalid admin credentials.'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-wrap {
  display: flex;
  justify-content: center;
  padding-top: 32px;
}

.login-card {
  width: 100%;
  max-width: 440px;
  padding: 32px 28px;
  text-align: center;
}

.lock-badge {
  width: 64px;
  height: 64px;
  margin: 0 auto 12px;
  border-radius: 50%;
  border: 2px solid #86efac;
  background: #f0fdf4;
  display: grid;
  place-items: center;
  font-size: 1.7rem;
}

h1 {
  margin: 0 0 6px;
  font-size: 1.5rem;
}

.sub {
  margin: 0 0 20px;
  color: var(--admin-muted);
}

.login-form {
  text-align: left;
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.lbl {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-weight: 600;
  font-size: 0.92rem;
}

.lbl input {
  width: 100%;
  padding: 10px 14px;
  border: none;
  border-radius: 6px;
  background: #d1d5db;
  font-size: 0.95rem;
}

.pass-wrap {
  display: flex;
  align-items: center;
  background: #d1d5db;
  border-radius: 6px;
  padding-right: 8px;
}

.pass-wrap input {
  background: transparent;
  outline: none;
}

.eye-btn {
  border: none;
  background: transparent;
  cursor: pointer;
}

.login-btn {
  margin-top: 6px;
  background: #22c55e;
  color: #ffffff;
  border: none;
  border-radius: 8px;
  padding: 12px;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
}

.forgot-link {
  margin-top: 14px;
  background: transparent;
  border: none;
  text-decoration: underline;
  cursor: pointer;
  color: #1f2937;
  font-weight: 600;
}

.demo-creds {
  margin: 14px 0 0;
  font-size: 0.82rem;
  color: var(--admin-muted);
}
</style>
