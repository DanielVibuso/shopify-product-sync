import { ref, onMounted, onUnmounted } from 'vue'
import { fetchProducts } from '../api/products'

/**
 * @param {Object} [options]
 * @param {number} [options.pollInterval] - Refetch products every N ms (e.g. 10000 for 10s). Cleared on unmount.
 */
export function useProducts(options = {}) {
  const { pollInterval } = options
  const products = ref([])
  const loading = ref(true)
  const error = ref(null)

  /** @param {boolean} [silent] - If true, don't show loading state (for background refresh) */
  async function load(silent = false) {
    if (!silent) {
      loading.value = true
      error.value = null
    }
    try {
      const data = await fetchProducts()
      products.value = data?.products ?? []
    } catch (e) {
      error.value = e.message || 'Failed to load products'
      products.value = []
    } finally {
      loading.value = false
    }
  }

  let pollTimer = null

  onMounted(() => {
    load()
    if (pollInterval > 0) {
      pollTimer = setInterval(() => load(true), pollInterval)
    }
  })

  onUnmounted(() => {
    if (pollTimer) clearInterval(pollTimer)
  })

  return { products, loading, error, reload: () => load() }
}
