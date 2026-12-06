<template>
  <div class="app-shell">
    <div v-if="store.isOfflineDemo" class="demo-banner">
      Preview Demo Mode (local data) — Start PHP backend on port 8080 for live MySQL persistence.
    </div>
    <NavbarHeader />
    <main class="app-main">
      <router-view />
    </main>
    <FooterBar />

    <div v-if="store.toast" class="toast" :class="store.toast.type">
      {{ store.toast.message }}
    </div>
  </div>
</template>

<script setup>
import NavbarHeader from './components/NavbarHeader.vue'
import FooterBar from './components/FooterBar.vue'
import { store } from './stores/store'
</script>

<style scoped>
.app-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.app-main {
  flex: 1;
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
  font-size: 0.9rem;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
}

.toast.success {
  background: var(--bb-green);
}

.toast.error {
  background: #dc2626;
}
</style>
