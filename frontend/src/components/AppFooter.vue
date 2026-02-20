<template>
  <footer class="footer" role="contentinfo">
    <div class="footer__inner">
      <span class="footer__text">Shopify Product Sync</span>
      <span class="footer__text footer__text--muted">GraphQL + Vue 3</span>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  margin-top: auto;
  background: var(--color-surface);
  border-top: 1px solid var(--color-border);
}

.footer__inner {
  max-width: 1280px;
  margin: 0 auto;
  padding: var(--space-4);
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: var(--space-2);
}

.footer__text {
  font-size: 0.875rem;
  color: var(--color-text-muted);
}

.footer__text--muted {
  opacity: 0.8;
}
</style>
