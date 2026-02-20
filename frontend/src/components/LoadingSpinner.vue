<template>
  <div class="spinner" role="status" aria-label="Loading">
    <span class="spinner__dot" />
    <span class="spinner__dot" />
    <span class="spinner__dot" />
  </div>
</template>

<style scoped>
.spinner {
  display: inline-flex;
  gap: 6px;
  align-items: center;
  justify-content: center;
}

.spinner__dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--color-accent);
  animation: bounce 0.6s ease-in-out infinite both;
}

.spinner__dot:nth-child(2) {
  animation-delay: 0.1s;
}

.spinner__dot:nth-child(3) {
  animation-delay: 0.2s;
}

@keyframes bounce {
  0%,
  80%,
  100% {
    transform: scale(0.6);
    opacity: 0.6;
  }
  40% {
    transform: scale(1);
    opacity: 1;
  }
}
</style>
