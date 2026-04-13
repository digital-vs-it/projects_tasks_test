import { defineStore } from 'pinia'
import { api } from '../lib/api'

const TOKEN_KEY = 'projects_tasks_token'
const USER_KEY = 'projects_tasks_user'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem(TOKEN_KEY),
    user: JSON.parse(localStorage.getItem(USER_KEY) || 'null'),
    ready: false,
  }),
  actions: {
    async init() {
      if (!this.token) {
        this.ready = true
        return
      }

      try {
        const { data } = await api.get('/me')
        this.user = data.user
        this.persist()
      } catch {
        this.clearAuth()
      } finally {
        this.ready = true
      }
    },
    async login(payload) {
      const { data } = await api.post('/login', payload)
      this.token = data.token
      this.user = data.user
      this.persist()
    },
    async register(payload) {
      const { data } = await api.post('/register', payload)
      this.token = data.token
      this.user = data.user
      this.persist()
    },
    async logout() {
      try {
        await api.post('/logout')
      } finally {
        this.clearAuth()
      }
    },
    persist() {
      localStorage.setItem(TOKEN_KEY, this.token)
      localStorage.setItem(USER_KEY, JSON.stringify(this.user))
    },
    clearAuth() {
      this.token = null
      this.user = null
      localStorage.removeItem(TOKEN_KEY)
      localStorage.removeItem(USER_KEY)
    },
  },
})
