import { graphql } from './client'

const PRODUCTS_QUERY = `
  query Products {
    products {
      id
      shopifyId
      title
      price
      active
    }
  }
`

/**
 * @returns {Promise<{ products: Array<{ id: string, shopifyId: string, title: string, price: string, active: boolean }> }>}
 */
export async function fetchProducts() {
  const data = await graphql(PRODUCTS_QUERY)
  return data
}
