<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import AppShell from '../components/AppShell.vue'
import TaskForm from '../components/TaskForm.vue'
import PaginationControls from '../components/PaginationControls.vue'
import { api } from '../lib/api'

const route = useRoute()
const task = ref(null)
const comments = ref([])
const meta = ref({})
const assignees = ref([])
const loading = ref(false)
const saving = ref(false)
const commentSaving = ref(false)
const error = ref('')
const formErrors = ref({})
const commentBody = ref('')

const taskProjectId = computed(() => task.value?.project?.id)

async function fetchTask() {
  const { data } = await api.get(`/tasks/${route.params.id}`)
  task.value = data.data
}

async function fetchProjectUsers() {
  if (!taskProjectId.value) {
    return
  }

  const { data } = await api.get('/users', { params: { project_id: taskProjectId.value } })
  assignees.value = data.data
}

async function fetchComments(page = 1) {
  loading.value = true
  error.value = ''

  try {
    const { data } = await api.get(`/tasks/${route.params.id}/comments`, { params: { page } })
    comments.value = data.data
    meta.value = data.meta
  } catch {
    error.value = 'Unable to load comments right now.'
  } finally {
    loading.value = false
  }
}

async function saveTask(payload) {
  saving.value = true
  formErrors.value = {}

  try {
    const { data } = await api.put(`/tasks/${route.params.id}`, payload)
    task.value = data.data
  } catch (requestError) {
    formErrors.value = requestError.response?.data?.errors || {}
  } finally {
    saving.value = false
  }
}

async function addComment() {
  commentSaving.value = true

  try {
    await api.post(`/tasks/${route.params.id}/comments`, { body: commentBody.value })
    commentBody.value = ''
    await fetchComments()
  } finally {
    commentSaving.value = false
  }
}

onMounted(async () => {
  await fetchTask()
  await fetchProjectUsers()
  await fetchComments()
})
</script>

<template>
  <AppShell>
    <div v-if="task" class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
      <section class="space-y-6">
        <div class="rounded-lg bg-white p-5 shadow-sm">
          <RouterLink class="text-sm text-slate-500" :to="`/projects/${task.project.id}`">Back to project</RouterLink>
          <h1 class="mt-2 text-2xl font-semibold">{{ task.title }}</h1>
          <p class="mt-2 text-sm text-slate-500">{{ task.description || 'No description yet.' }}</p>

          <div class="mt-4 flex flex-wrap gap-2 text-sm text-slate-500">
            <span class="rounded-full bg-slate-100 px-3 py-1">Status: {{ task.status }}</span>
            <span class="rounded-full bg-slate-100 px-3 py-1">Priority: {{ task.priority }}</span>
            <span class="rounded-full bg-slate-100 px-3 py-1">Assignee: {{ task.assignee?.name || 'Unassigned' }}</span>
            <span class="rounded-full bg-slate-100 px-3 py-1">Due: {{ task.due_date || 'No due date' }}</span>
          </div>
        </div>

        <div class="rounded-lg bg-white p-5 shadow-sm">
          <h2 class="text-lg font-semibold">Edit task</h2>
          <p class="mt-1 text-sm text-slate-500">Update the task without leaving the page.</p>
          <div class="mt-4">
            <TaskForm :assignees="assignees" :errors="formErrors" :saving="saving" :task="task" @submit="saveTask" />
          </div>
        </div>
      </section>

      <section class="space-y-6">
        <div class="rounded-lg bg-white p-5 shadow-sm">
          <h2 class="text-lg font-semibold">Comments</h2>
          <p class="mt-1 text-sm text-slate-500">A simple thread for updates and decisions.</p>

          <form class="mt-4 space-y-3" @submit.prevent="addComment">
            <textarea
              v-model="commentBody"
              class="min-h-28 w-full rounded-lg border border-slate-300 px-3 py-2"
              placeholder="Write a comment"
            />
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white" :disabled="commentSaving || !commentBody" type="submit">
              {{ commentSaving ? 'Posting...' : 'Add comment' }}
            </button>
          </form>
        </div>

        <div class="rounded-lg bg-white p-5 shadow-sm">
          <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
          <p v-else-if="loading" class="text-sm text-slate-500">Loading comments...</p>
          <div v-else-if="comments.length" class="space-y-4">
            <article v-for="comment in comments" :key="comment.id" class="rounded-lg border border-slate-200 p-4">
              <div class="flex items-center justify-between gap-3">
                <p class="font-medium">{{ comment.user.name }}</p>
                <p class="text-sm text-slate-500">{{ new Date(comment.created_at).toLocaleString() }}</p>
              </div>
              <p class="mt-3 text-sm text-slate-700">{{ comment.body }}</p>
            </article>

            <PaginationControls :meta="meta" @change="fetchComments" />
          </div>
          <p v-else class="text-sm text-slate-500">No comments yet.</p>
        </div>
      </section>
    </div>
  </AppShell>
</template>
