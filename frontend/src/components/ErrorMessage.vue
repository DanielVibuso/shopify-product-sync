<template>
  <div class="error" role="alert">
    <p class="error__message">{{ message }}</p>
    <button v-if="retry" type="button" class="error__retry" @click="$emit('retry')">
      Try again
    </button>
  </div>
</template>

<script setup>
defineProps({
  message: { type: String, required: true },
  retry: { type: Boolean, default: false },
})

defineEmits(['retry'])
</script>

<style scoped>
.error {
  background: rgba(248, 113, 113, 0.1);
  border: 1px solid var(--color-error);
  border-radius: var(--radius-lg);
  padding: var(--space-5);
  text-align: center;
}

.error__message {
  margin: 0 0 var(--space-3);
  color: var(--color-error);
}

.error__retry {
  padding: var(--space-2) var(--space-4);
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius);
  color: var(--color-text);
  font-size: 0.9375rem;
  transition: background var(--transition), border-color var(--transition);
}

.error__retry:hover {
  background: var(--color-surface-hover);
  border-color: var(--color-accent);
}
</style>
