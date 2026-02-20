<template>
  <div class="products">
    <h1 class="products__title">Products</h1>
    <p v-if="!loading && !error" class="products__count">
      {{ products.length }} product{{ products.length === 1 ? '' : 's' }}
    </p>

    <div v-if="loading" class="products__state">
      <LoadingSpinner />
      <span class="products__state-text">Loading products…</span>
    </div>

    <ErrorMessage
      v-else-if="error"
      :message="error"
      retry
      @retry="reload"
    />

    <ProductGrid v-else :products="products" />
  </div>
</template>

<script setup>
import { useProducts } from '../composables/useProducts'
import ProductGrid from '../components/ProductGrid.vue'
import LoadingSpinner from '../components/LoadingSpinner.vue'
import ErrorMessage from '../components/ErrorMessage.vue'

// Refetch products every 10s so the list updates in real time
const { products, loading, error, reload } = useProducts({ pollInterval: 10_000 })
</script>

<style scoped>
.products__title {
  margin: 0 0 var(--space-2);
  font-size: clamp(1.5rem, 4vw, 2rem);
  font-weight: 700;
  letter-spacing: -0.02em;
}

.products__count {
  margin: 0 0 var(--space-6);
  color: var(--color-text-muted);
  font-size: 0.9375rem;
}

.products__state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--space-4);
  padding: var(--space-10) var(--space-4);
}

.products__state-text {
  color: var(--color-text-muted);
}
</style>
