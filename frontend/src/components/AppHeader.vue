<template>
  <header class="header" role="banner">
    <div class="header__inner">
      <router-link to="/" class="logo">Shopify Sync</router-link>
      <nav class="nav" aria-label="Main">
        <router-link to="/" class="nav__link">Home</router-link>
        <router-link to="/products" class="nav__link">Products</router-link>
      </nav>
      <button
        class="menu-btn"
        type="button"
        aria-label="Toggle menu"
        :aria-expanded="menuOpen"
        @click="menuOpen = !menuOpen"
      >
        <span class="menu-btn__bar" />
        <span class="menu-btn__bar" />
        <span class="menu-btn__bar" />
      </button>
    </div>
    <div v-show="menuOpen" class="mobile-nav" role="navigation">
      <router-link to="/" class="mobile-nav__link" @click="menuOpen = false">Home</router-link>
      <router-link to="/products" class="mobile-nav__link" @click="menuOpen = false">Products</router-link>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const menuOpen = ref(false)

function closeOnEscape(e) {
  if (e.key === 'Escape') menuOpen.value = false
}

function closeOnResize() {
  if (window.innerWidth >= 640) menuOpen.value = false
}

onMounted(() => {
  window.addEventListener('keydown', closeOnEscape)
  window.addEventListener('resize', closeOnResize)
})
onUnmounted(() => {
  window.removeEventListener('keydown', closeOnEscape)
  window.removeEventListener('resize', closeOnResize)
})
</script>

<style scoped>
.header {
  background: var(--color-surface);
  border-bottom: 1px solid var(--color-border);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header__inner {
  max-width: 1280px;
  margin: 0 auto;
  padding: var(--space-3) var(--space-4);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: var(--space-4);
}

.logo {
  font-weight: 700;
  font-size: 1.25rem;
  color: var(--color-text);
  letter-spacing: -0.02em;
}

.nav {
  display: none;
  gap: var(--space-2);
}

@media (min-width: 640px) {
  .nav {
    display: flex;
  }
}

.nav__link {
  padding: var(--space-2) var(--space-3);
  border-radius: var(--radius);
  color: var(--color-text-muted);
  font-size: 0.9375rem;
}
.nav__link.router-link-active {
  color: var(--color-accent);
  background: rgba(56, 189, 248, 0.1);
}

.menu-btn {
  display: flex;
  flex-direction: column;
  gap: 5px;
  padding: var(--space-2);
  background: none;
  border: none;
  color: var(--color-text);
}

@media (min-width: 640px) {
  .menu-btn {
    display: none;
  }
}

.menu-btn__bar {
  width: 22px;
  height: 2px;
  background: currentColor;
  border-radius: 1px;
}

.mobile-nav {
  padding: var(--space-3) var(--space-4);
  border-top: 1px solid var(--color-border);
  display: flex;
  flex-direction: column;
  gap: var(--space-2);
}

@media (min-width: 640px) {
  .mobile-nav {
    display: none;
  }
}

.mobile-nav__link {
  padding: var(--space-3);
  border-radius: var(--radius);
  color: var(--color-text-muted);
}
.mobile-nav__link.router-link-active {
  color: var(--color-accent);
  background: rgba(56, 189, 248, 0.1);
}
</style>
