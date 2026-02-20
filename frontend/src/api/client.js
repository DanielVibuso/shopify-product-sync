/**
 * Resolve GraphQL endpoint: in dev we call the backend (same host or env), in production same host.
 * Browser always calls the same origin or VITE_GRAPHQL_URL.
 */
function getGraphQLUrl() {
  if (import.meta.env.VITE_GRAPHQL_URL) {
    return import.meta.env.VITE_GRAPHQL_URL
  }
  if (import.meta.env.DEV) {
    return 'http://localhost:8000/api/graphql'
  }
  return '/api/graphql'
}

export async function graphql(query, variables = {}) {
  const url = getGraphQLUrl()
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    body: JSON.stringify({ query, variables }),
  })

  if (!res.ok) {
    const text = await res.text()
    throw new Error(`GraphQL error ${res.status}: ${text}`)
  }

  const json = await res.json()
  if (json.errors?.length) {
    const msg = json.errors.map((e) => e.message).join('; ')
    throw new Error(msg)
  }
  return json.data
}
