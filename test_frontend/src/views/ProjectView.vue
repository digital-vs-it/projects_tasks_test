<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import AppShell from '../components/AppShell.vue'
import ModalDialog from '../components/ModalDialog.vue'
import PaginationControls from '../components/PaginationControls.vue'
import TaskForm from '../components/TaskForm.vue'
import { api } from '../lib/api'

const route = useRoute()
const project = ref(null)
const tasks = ref([])
const meta = ref({})
const loading = ref(false)
const saving = ref(false)
const error = ref('')
const formErrors = ref({})
const showTaskModal = ref(false)
const editingTask = ref(null)

const filters = reactive({
  q: '',
  status: '',
  priority: '',
  assignee_id: '',
  page: 1,
})

const assignees = computed(() => {
  if (!project.value) {
    return []
  }

  const people = [project.value.owner, ...(project.value.members || [])]
  return people.filter((person, index, list) => list.findIndex((item) => item.id === person.id) === index)
})

async function fetchProject() {
  const { data } = await api.get(`/projects/${route.params.id}`)
  project.value = data.data
}

async function fetchTasks() {
  loading.value = true
  error.value = ''

  try {
    const { data } = await api.get(`/projects/${route.params.id}/tasks`, { params: filters })
    tasks.value = data.data
    meta.value = data.meta
  } catch {
    error.value = 'Unable to load tasks right now.'
  } finally {
    loading.value = false
  }
}

function openCreateTask() {
  editingTask.value = null
  formErrors.value = {}
  showTaskModal.value = true
}

function openEditTask(task) {
  editingTask.value = task
  formErrors.value = {}
  showTaskModal.value = true
}

async function saveTask(payload) {
  saving.value = true
  formErrors.value = {}

  try {
    if (editingTask.value) {
      await api.put(`/tasks/${editingTask.value.id}`, payload)
    } else {
      await api.post(`/projects/${route.params.id}/tasks`, payload)
    }

    showTaskModal.value = false
    await fetchTasks()
  } catch (requestError) {
    formErrors.value = requestError.response?.data?.errors || {}
  } finally {
    saving.value = false
  }
}

async function deleteTask(task) {
  if (!window.confirm(`Delete "${task.title}"?`)) {
    return
  }

  await api.delete(`/tasks/${task.id}`)
  await fetchTasks()
}

async function applyFilters() {
  filters.page = 1
  await fetchTasks()
}

async function changePage(page) {
  filters.page = page
  await fetchTasks()
}

onMounted(async () => {
  await fetchProject()
  await fetchTasks()
})
</script>

<template>
  <AppShell>
    <div class="space-y-6">
      <section v-if="project" class="rounded-lg bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
          <div>
            <RouterLink class="text-sm text-slate-500" to="/projects">Back to projects</RouterLink>
            <h1 class="mt-2 text-2xl font-semibold">{{ project.name }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ project.description || 'No description yet.' }}</p>
          </div>

          <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white" type="button" @click="openCreateTask">
            New task
          </button>
        </div>

        <div class="mt-4 flex flex-wrap gap-2 text-sm text-slate-500">
          <span class="rounded-full bg-slate-100 px-3 py-1">Owner: {{ project.owner.name }}</span>
          <span
            v-for="member in project.members"
            :key="member.id"
            class="rounded-full bg-slate-100 px-3 py-1"
          >
            {{ member.name }}
          </span>
        </div>
      </section>

      <section class="rounded-lg bg-white p-5 shadow-sm">
        <form class="grid gap-3 lg:grid-cols-5" @submit.prevent="applyFilters">
          <input v-model="filters.q" class="rounded-lg border border-slate-300 px-3 py-2" placeholder="Search by title" type="text" />

          <select v-model="filters.status" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Any status</option>
            <option value="todo">Todo</option>
            <option value="in_progress">In progress</option>
            <option value="done">Done</option>
          </select>

          <select v-model="filters.priority" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Any priority</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
          </select>

          <select v-model="filters.assignee_id" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Any assignee</option>
            <option v-for="assignee in assignees" :key="assignee.id" :value="assignee.id">
              {{ assignee.name }}
            </option>
          </select>

          <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium" type="submit">
            Apply
          </button>
        </form>
      </section>

      <section class="rounded-lg bg-white p-5 shadow-sm">
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <p v-else-if="loading" class="text-sm text-slate-500">Loading tasks...</p>
        <div v-else-if="tasks.length" class="space-y-4">
          <article v-for="task in tasks" :key="task.id" class="rounded-lg border border-slate-200 p-4">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
              <div class="space-y-3">
                <div>
                  <RouterLink :to="`/tasks/${task.id}`" class="text-lg font-semibold text-slate-900">{{ task.title }}</RouterLink>
                  <p class="mt-1 text-sm text-slate-500">{{ task.description || 'No description yet.' }}</p>
                </div>

                <div class="flex flex-wrap gap-2 text-sm text-slate-500">
                  <span class="rounded-full bg-slate-100 px-3 py-1">Status: {{ task.status }}</span>
                  <span class="rounded-full bg-slate-100 px-3 py-1">Priority: {{ task.priority }}</span>
                  <span class="rounded-full bg-slate-100 px-3 py-1">Assignee: {{ task.assignee?.name || 'Unassigned' }}</span>
                  <span class="rounded-full bg-slate-100 px-3 py-1">Comments: {{ task.comments_count }}</span>
                </div>
              </div>

              <div class="flex flex-wrap gap-2">
                <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm" type="button" @click="openEditTask(task)">
                  Edit
                </button>
                <button class="rounded-lg border border-rose-300 px-3 py-2 text-sm text-rose-700" type="button" @click="deleteTask(task)">
                  Delete
                </button>
              </div>
            </div>
          </article>

          <PaginationControls :meta="meta" @change="changePage" />
        </div>
        <p v-else class="text-sm text-slate-500">No tasks match the current filters.</p>
      </section>
    </div>

    <ModalDialog v-if="showTaskModal" :title="editingTask ? 'Edit task' : 'Create task'" @close="showTaskModal = false">
      <TaskForm :assignees="assignees" :errors="formErrors" :saving="saving" :task="editingTask" @submit="saveTask" />
    </ModalDialog>
  </AppShell>
</template>
