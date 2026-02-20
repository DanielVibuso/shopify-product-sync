<template>
  <article class="card" :class="{ 'card--inactive': !product.active }">
    <div class="card__badge" :class="product.active ? 'card__badge--active' : 'card__badge--inactive'">
      {{ product.active ? 'Active' : 'Inactive' }}
    </div>
    <h3 class="card__title">{{ product.title }}</h3>
    <p class="card__price">{{ formatPrice(product.price) }}</p>
    <p class="card__meta">Shopify ID: {{ product.shopifyId }}</p>
  </article>
</template>

<script setup>
defineProps({
  product: {
    type: Object,
    required: true,
    validator(p) {
      return ['id', 'shopifyId', 'title', 'price', 'active'].every((k) => k in p)
    },
  },
})

function formatPrice(price) {
  if (price == null || price === '') return '—'
  const n = parseFloat(price)
  if (Number.isNaN(n)) return price
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 2,
  }).format(n)
}
</script>

<style scoped>
.card {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: var(--space-5);
  position: relative;
  transition: border-color var(--transition), box-shadow var(--transition);
}

.card:hover {
  border-color: var(--color-accent);
  box-shadow: var(--shadow);
}

.card--inactive {
  opacity: 0.85;
}

.card__badge {
  position: absolute;
  top: var(--space-3);
  right: var(--space-3);
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.2em 0.5em;
  border-radius: var(--radius);
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.card__badge--active {
  background: rgba(74, 222, 128, 0.2);
  color: var(--color-success);
}

.card__badge--inactive {
  background: rgba(148, 163, 184, 0.2);
  color: var(--color-text-muted);
}

.card__title {
  margin: 0 0 var(--space-2);
  font-size: 1.125rem;
  font-weight: 600;
  line-height: 1.3;
  padding-right: 5rem;
}

.card__price {
  margin: 0 0 var(--space-2);
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--color-accent);
  font-variant-numeric: tabular-nums;
}

.card__meta {
  margin: 0;
  font-size: 0.8125rem;
  color: var(--color-text-muted);
  font-family: var(--font-mono);
}
</style>
