<template>
  <div class="adm-shell">
    <div v-if="adminStore.isOfflineDemo" class="demo-banner">
      Preview Demo Mode (local data) — Start PHP backend on port 8080 for live MySQL sync.
    </div>
    <AdminHeader />
    <main>
      <router-view />
    </main>

    <div v-if="adminStore.toast" class="toast" :class="adminStore.toast.type">
      {{ adminStore.toast.message }}
    </div>
  </div>
</template>

<script setup>
import AdminHeader from './components/AdminHeader.vue'
import { adminStore } from './services/adminApi'
</script>

<style scoped>
.adm-shell {
  min-height: 100vh;
}

.demo-banner {
  background: #fef3c7;
  color: #92400e;
  text-align: center;
  padding: 6px 12px;
  font-size: 0.8rem;
  font-weight: 600;
}

.toast {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 999;
  padding: 12px 18px;
  border-radius: 8px;
  color: #ffffff;
  font-weight: 600;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
}

.toast.success {
  background: var(--admin-green);
}

.toast.error {
  background: var(--admin-red);
}
</style>
