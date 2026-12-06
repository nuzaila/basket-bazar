<template>
  <div class="page-container auth-wrap">
    <div class="card auth-card">
      <img src="/images/logo.svg" alt="Basket Bazaar Logo" class="auth-logo" />

      <template v-if="mode === 'login'">
        <h1>Welcome to Basket Bazaar</h1>
        <p class="auth-sub">Please sign in to continue</p>

        <div v-if="errorMsg" class="alert-error">{{ errorMsg }}</div>
        <div v-if="successMsg" class="alert-success">{{ successMsg }}</div>

        <form class="auth-form" @submit.prevent="handleLogin">
          <div class="input-group">
            <span class="input-icon">👤</span>
            <input v-model="loginForm.identifier" type="text" placeholder="Email or Phone Number" required />
          </div>

          <div class="input-group">
            <span class="input-icon">🔒</span>
            <input
              v-model="loginForm.password"
              :type="showPass ? 'text' : 'password'"
              placeholder="Password"
              required
            />
            <button type="button" class="eye-btn" @click="showPass = !showPass" aria-label="Toggle password">
              {{ showPass ? '🙈' : '👁️' }}
            </button>
          </div>

          <div class="forgot-row">
            <button type="button" class="text-link" @click="mode = 'forgot'; errorMsg = ''; successMsg = ''">
              Forgot Password?
            </button>
          </div>

          <button type="submit" class="btn-primary auth-btn" :disabled="loading">
            {{ loading ? 'Signing in...' : 'Login' }}
          </button>
        </form>

        <div class="or-line">OR</div>

        <button type="button" class="btn-outline auth-btn" @click="mode = 'register'; errorMsg = ''; successMsg = ''">
          Create New Account
        </button>

        <p class="demo-hint">Demo customer: <code>fernando@example.com</code> / <code>password</code></p>
        <p class="admin-switch">
          Login as Admin?
          <a href="http://localhost:5174" target="_blank" rel="noopener">Click here</a>
        </p>
      </template>

      <template v-else-if="mode === 'register'">
        <h1>Create New Account</h1>
        <p class="auth-sub">Join Basket Bazaar for online COD ordering</p>

        <div v-if="errorMsg" class="alert-error">{{ errorMsg }}</div>

        <form class="auth-form" @submit.prevent="handleRegister">
          <input v-model="regForm.name" type="text" placeholder="Full Name" required class="plain-input" />
          <input v-model="regForm.phone" type="tel" placeholder="Phone Number (e.g. 0771234567)" required class="plain-input" />
          <input v-model="regForm.email" type="email" placeholder="Email Address" required class="plain-input" />
          <input v-model="regForm.address" type="text" placeholder="Delivery Street Address" required class="plain-input" />
          <select v-model="regForm.city" class="plain-input" required>
            <option v-for="c in ALLOWED_CITIES" :key="c" :value="c">{{ c }}</option>
          </select>
          <input v-model="regForm.password" type="password" placeholder="Password (min 6 characters)" required class="plain-input" />

          <button type="submit" class="btn-primary auth-btn" :disabled="loading">
            {{ loading ? 'Creating Account...' : 'Register' }}
          </button>
        </form>

        <button type="button" class="btn-outline auth-btn" style="margin-top: 12px" @click="mode = 'login'; errorMsg = ''">
          Back to Login
        </button>
      </template>

      <template v-else>
        <h1>Reset Password</h1>
        <p class="auth-sub">Enter your registered email or phone number</p>

        <div v-if="errorMsg" class="alert-error">{{ errorMsg }}</div>

        <form class="auth-form" @submit.prevent="handleForgot">
          <input v-model="forgotForm.identifier" type="text" placeholder="Email or Phone Number" required class="plain-input" />
          <input v-model="forgotForm.new_password" type="password" placeholder="New Password (min 6 chars)" required class="plain-input" />
          <button type="submit" class="btn-primary auth-btn" :disabled="loading">
            {{ loading ? 'Updating...' : 'Update Password' }}
          </button>
        </form>

        <button type="button" class="btn-outline auth-btn" style="margin-top: 12px" @click="mode = 'login'; errorMsg = ''">
          Back to Login
        </button>
      </template>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ALLOWED_CITIES, api } from '../services/api'
import { setAuth, showToast } from '../stores/store'

const router = useRouter()
const route = useRoute()

const mode = ref('login')
const showPass = ref(false)
const loading = ref(false)
const errorMsg = ref('')
const successMsg = ref('')

const loginForm = reactive({ identifier: '', password: '' })
const regForm = reactive({ name: '', phone: '', email: '', address: '', city: 'Akkaraipattu', password: '' })
const forgotForm = reactive({ identifier: '', new_password: '' })

async function handleLogin() {
  errorMsg.value = ''
  loading.value = true
  try {
    const res = await api.login(loginForm.identifier, loginForm.password)
    setAuth(res.user, res.token)
    showToast(`Welcome back, ${res.user.name}!`)
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/'
    router.push(redirect)
  } catch (err) {
    errorMsg.value = err.message || 'Login failed.'
  } finally {
    loading.value = false
  }
}

async function handleRegister() {
  errorMsg.value = ''
  loading.value = true
  try {
    const res = await api.register({ ...regForm })
    setAuth(res.user, res.token)
    showToast(`Account created! Welcome, ${res.user.name}`)
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/'
    router.push(redirect)
  } catch (err) {
    errorMsg.value = err.message || 'Registration failed.'
  } finally {
    loading.value = false
  }
}

async function handleForgot() {
  errorMsg.value = ''
  loading.value = true
  try {
    const res = await api.forgotPassword(forgotForm.identifier, forgotForm.new_password)
    successMsg.value = res.message
    mode.value = 'login'
  } catch (err) {
    errorMsg.value = err.message || 'Could not reset password.'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.auth-wrap {
  display: flex;
  justify-content: center;
  padding-top: 28px;
}

.auth-card {
  width: 100%;
  max-width: 440px;
  padding: 32px 26px;
  text-align: center;
}

.auth-logo {
  width: 96px;
  height: 96px;
  margin-bottom: 12px;
}

h1 {
  margin: 0 0 6px;
  font-size: 1.5rem;
}

.auth-sub {
  margin: 0 0 18px;
  color: var(--bb-muted);
  font-size: 0.94rem;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 12px;
}

.input-group {
  display: flex;
  align-items: center;
  border: 1px solid #9ca3af;
  border-radius: 6px;
  padding: 4px 10px;
  background: #ffffff;
}

.input-icon {
  margin-right: 8px;
  font-size: 1rem;
}

.input-group input {
  flex: 1;
  border: none;
  outline: none;
  padding: 9px 4px;
  font-size: 0.95rem;
}

.eye-btn {
  border: none;
  background: transparent;
  cursor: pointer;
  font-size: 1rem;
}

.plain-input {
  width: 100%;
  padding: 11px 12px;
  border: 1px solid #9ca3af;
  border-radius: 6px;
  font-size: 0.95rem;
  background: #ffffff;
}

.forgot-row {
  text-align: right;
}

.text-link {
  border: none;
  background: transparent;
  color: var(--bb-green);
  font-weight: 600;
  cursor: pointer;
  font-size: 0.88rem;
}

.auth-btn {
  width: 100%;
  padding: 11px;
}

.or-line {
  margin: 14px 0;
  color: var(--bb-muted);
  font-size: 0.88rem;
  font-weight: 600;
}

.demo-hint {
  margin: 16px 0 6px;
  font-size: 0.8rem;
  color: var(--bb-muted);
}

.admin-switch {
  margin: 10px 0 0;
  font-size: 0.9rem;
}

.admin-switch a {
  color: var(--bb-green);
  font-weight: 700;
  text-decoration: underline;
}
</style>
