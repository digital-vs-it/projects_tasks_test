<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

async function logout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <div class="min-h-screen bg-slate-100">
    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
        <div>
          <p class="text-lg font-semibold">Projects & Tasks</p>
          <p class="text-sm text-slate-500">{{ authStore.user?.name }} • {{ authStore.user?.role }}</p>
        </div>

        <div class="flex items-center gap-3">
          <RouterLink class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700" to="/projects">
            Projects
          </RouterLink>
          <button
            class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white"
            type="button"
            @click="logout"
          >
            Logout
          </button>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6">
      <slot />
    </main>
  </div>
</template>
