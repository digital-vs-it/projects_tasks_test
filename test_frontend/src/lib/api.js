import axios from 'axios'

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  headers: {
    Accept: 'application/json',
  },
})

export function setupApiInterceptors(authStore, router) {
  api.interceptors.request.use((config) => {
    if (authStore.token) {
      config.headers.Authorization = `Bearer ${authStore.token}`
    }

    return config
  })

  api.interceptors.response.use(
    (response) => response,
    async (error) => {
      if (error.response?.status === 401 && authStore.token) {
        authStore.clearAuth()

        if (router.currentRoute.value.path !== '/login') {
          await router.push('/login')
        }
      }

      return Promise.reject(error)
    },
  )
}
