<template>
  <div class="home">
    <h1 class="home__title">Shopify Product Sync</h1>
    <p class="home__lead">
      Products synced from Shopify are listed in the database and exposed via GraphQL.
    </p>
    <router-link to="/products" class="home__cta">View products</router-link>
  </div>
</template>

<style scoped>
.home {
  text-align: center;
  padding: var(--space-8) var(--space-4);
}

.home__title {
  margin: 0 0 var(--space-4);
  font-size: clamp(1.75rem, 5vw, 2.5rem);
  font-weight: 700;
  letter-spacing: -0.03em;
  line-height: 1.2;
}

.home__lead {
  margin: 0 0 var(--space-6);
  max-width: 36ch;
  margin-left: auto;
  margin-right: auto;
  color: var(--color-text-muted);
  font-size: 1.0625rem;
}

.home__cta {
  display: inline-block;
  padding: var(--space-3) var(--space-6);
  background: var(--color-accent);
  color: var(--color-bg);
  border-radius: var(--radius);
  font-weight: 600;
  transition: background var(--transition), transform 0.15s ease;
}

.home__cta:hover {
  background: var(--color-accent-hover);
  transform: translateY(-1px);
}
</style>
