const API_URL = import.meta.env.VITE_API_URL

export function authFetch(url, options = {}) {
  const token = localStorage.getItem('token')
  return fetch(`${API_URL}${url}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`,
      ...options.headers,
    }
  })
}