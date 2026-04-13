<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  task: {
    type: Object,
    default: null,
  },
  assignees: {
    type: Array,
    default: () => [],
  },
  saving: {
    type: Boolean,
    default: false,
  },
  errors: {
    type: Object,
    default: () => ({}),
  },
})

const emit = defineEmits(['submit'])

const form = reactive({
  title: '',
  description: '',
  status: 'todo',
  priority: 'medium',
  assignee_id: '',
  due_date: '',
})

watch(
  () => props.task,
  (task) => {
    form.title = task?.title || ''
    form.description = task?.description || ''
    form.status = task?.status || 'todo'
    form.priority = task?.priority || 'medium'
    form.assignee_id = task?.assignee?.id || ''
    form.due_date = task?.due_date || ''
  },
  { immediate: true },
)

function submit() {
  emit('submit', {
    title: form.title,
    description: form.description || null,
    status: form.status,
    priority: form.priority,
    assignee_id: form.assignee_id || null,
    due_date: form.due_date || null,
  })
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <div>
      <label class="mb-1 block text-sm font-medium text-slate-700">Title</label>
      <input v-model="form.title" class="w-full rounded-lg border border-slate-300 px-3 py-2" type="text" />
      <p v-if="errors.title?.[0]" class="mt-1 text-sm text-rose-600">{{ errors.title[0] }}</p>
    </div>

    <div>
      <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
      <textarea v-model="form.description" class="min-h-28 w-full rounded-lg border border-slate-300 px-3 py-2" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Status</label>
        <select v-model="form.status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
          <option value="todo">Todo</option>
          <option value="in_progress">In progress</option>
          <option value="done">Done</option>
        </select>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Priority</label>
        <select v-model="form.priority" class="w-full rounded-lg border border-slate-300 px-3 py-2">
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Assignee</label>
        <select v-model="form.assignee_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
          <option value="">Unassigned</option>
          <option v-for="assignee in assignees" :key="assignee.id" :value="assignee.id">
            {{ assignee.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Due date</label>
        <input v-model="form.due_date" class="w-full rounded-lg border border-slate-300 px-3 py-2" type="date" />
      </div>
    </div>

    <div class="flex justify-end">
      <button
        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white disabled:opacity-60"
        :disabled="saving"
        type="submit"
      >
        {{ saving ? 'Saving...' : 'Save task' }}
      </button>
    </div>
  </form>
</template>
