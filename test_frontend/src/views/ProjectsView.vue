<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { RouterLink } from 'vue-router'
import AppShell from '../components/AppShell.vue'
import ModalDialog from '../components/ModalDialog.vue'
import PaginationControls from '../components/PaginationControls.vue'
import ProjectForm from '../components/ProjectForm.vue'
import { api } from '../lib/api'

const filters = reactive({
  q: '',
  sort: '-created_at',
  page: 1,
})

const projects = ref([])
const meta = ref({})
const users = ref([])
const loading = ref(false)
const saving = ref(false)
const error = ref('')
const formErrors = ref({})
const showModal = ref(false)
const editingProject = ref(null)

const modalTitle = computed(() => (editingProject.value ? 'Edit project' : 'Create project'))

async function fetchUsers() {
  const { data } = await api.get('/users')
  users.value = data.data
}

async function fetchProjects() {
  loading.value = true
  error.value = ''

  try {
    const { data } = await api.get('/projects', { params: filters })
    projects.value = data.data
    meta.value = data.meta
  } catch {
    error.value = 'Unable to load projects right now.'
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingProject.value = null
  formErrors.value = {}
  showModal.value = true
}

function openEdit(project) {
  editingProject.value = project
  formErrors.value = {}
  showModal.value = true
}

async function saveProject(payload) {
  saving.value = true
  formErrors.value = {}

  try {
    if (editingProject.value) {
      await api.put(`/projects/${editingProject.value.id}`, payload)
    } else {
      await api.post('/projects', payload)
    }

    showModal.value = false
    await fetchProjects()
  } catch (requestError) {
    formErrors.value = requestError.response?.data?.errors || {}
  } finally {
    saving.value = false
  }
}

async function deleteProject(project) {
  if (!window.confirm(`Delete "${project.name}"?`)) {
    return
  }

  await api.delete(`/projects/${project.id}`)
  await fetchProjects()
}

async function changePage(page) {
  filters.page = page
  await fetchProjects()
}

async function submitFilters() {
  filters.page = 1
  await fetchProjects()
}

onMounted(async () => {
  await Promise.all([fetchUsers(), fetchProjects()])
})
</script>

<template>
  <AppShell>
    <div class="space-y-6">
      <section class="flex flex-col gap-4 rounded-lg bg-white p-5 shadow-sm lg:flex-row lg:items-end lg:justify-between">
        <div>
          <h1 class="text-2xl font-semibold">Projects</h1>
          <p class="mt-1 text-sm text-slate-500">Search, sort, and manage projects you can access.</p>
        </div>

        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white" type="button" @click="openCreate">
          New project
        </button>
      </section>

      <section class="rounded-lg bg-white p-5 shadow-sm">
        <form class="grid gap-3 md:grid-cols-[1fr_220px_auto]" @submit.prevent="submitFilters">
          <input
            v-model="filters.q"
            class="rounded-lg border border-slate-300 px-3 py-2"
            placeholder="Search by project name"
            type="text"
          />

          <select v-model="filters.sort" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="-created_at">Newest first</option>
            <option value="created_at">Oldest first</option>
            <option value="name">Name A-Z</option>
            <option value="-name">Name Z-A</option>
          </select>

          <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium" type="submit">
            Apply
          </button>
        </form>
      </section>

      <section class="rounded-lg bg-white p-5 shadow-sm">
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <p v-else-if="loading" class="text-sm text-slate-500">Loading projects...</p>
        <div v-else-if="projects.length" class="space-y-4">
          <article v-for="project in projects" :key="project.id" class="rounded-lg border border-slate-200 p-4">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
              <div class="space-y-3">
                <div>
                  <RouterLink :to="`/projects/${project.id}`" class="text-lg font-semibold text-slate-900">
                    {{ project.name }}
                  </RouterLink>
                  <p class="mt-1 text-sm text-slate-500">{{ project.description || 'No description yet.' }}</p>
                </div>

                <div class="flex flex-wrap gap-2 text-sm text-slate-500">
                  <span class="rounded-full bg-slate-100 px-3 py-1">Owner: {{ project.owner.name }}</span>
                  <span class="rounded-full bg-slate-100 px-3 py-1">Tasks: {{ project.tasks_count }}</span>
                  <span class="rounded-full bg-slate-100 px-3 py-1">Members: {{ project.members?.length || 0 }}</span>
                </div>
              </div>

              <div class="flex flex-wrap gap-2">
                <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm" type="button" @click="openEdit(project)">
                  Edit
                </button>
                <button class="rounded-lg border border-rose-300 px-3 py-2 text-sm text-rose-700" type="button" @click="deleteProject(project)">
                  Delete
                </button>
              </div>
            </div>
          </article>

          <PaginationControls :meta="meta" @change="changePage" />
        </div>
        <p v-else class="text-sm text-slate-500">No projects found for this query.</p>
      </section>
    </div>

    <ModalDialog v-if="showModal" :title="modalTitle" @close="showModal = false">
      <ProjectForm :errors="formErrors" :project="editingProject" :saving="saving" :users="users" @submit="saveProject" />
    </ModalDialog>
  </AppShell>
</template>
