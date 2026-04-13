<script setup>
import { reactive, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const form = reactive({
  email: '',
  password: '',
})

const loading = ref(false)
const error = ref('')

async function submit() {
  loading.value = true
  error.value = ''

  try {
    await authStore.login(form)
    router.push('/projects')
  } catch (requestError) {
    error.value = requestError.response?.data?.message || 'Unable to sign in.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-slate-100 px-4">
    <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-sm">
      <h1 class="text-2xl font-semibold">Login</h1>
      <p class="mt-2 text-sm text-slate-500">Use your email and password to continue.</p>

      <form class="mt-6 space-y-4" @submit.prevent="submit">
        <div>
          <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
          <input v-model="form.email" class="w-full rounded-lg border border-slate-300 px-3 py-2" type="email" />
        </div>

        <div>
          <label class="mb-1 block text-sm font-medium text-slate-700">Password</label>
          <input v-model="form.password" class="w-full rounded-lg border border-slate-300 px-3 py-2" type="password" />
        </div>

        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>

        <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white" :disabled="loading" type="submit">
          {{ loading ? 'Signing in...' : 'Sign in' }}
        </button>
      </form>

      <p class="mt-4 text-sm text-slate-500">
        No account yet?
        <RouterLink class="font-medium text-slate-900" to="/register">Create one</RouterLink>
      </p>
    </div>
  </div>
</template>
