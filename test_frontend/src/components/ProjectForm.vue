<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  project: {
    type: Object,
    default: null,
  },
  users: {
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
  name: '',
  description: '',
  member_ids: [],
})

watch(
  () => props.project,
  (project) => {
    form.name = project?.name || ''
    form.description = project?.description || ''
    form.member_ids = project?.members?.map((member) => member.id) || []
  },
  { immediate: true },
)

function toggleMember(id) {
  if (form.member_ids.includes(id)) {
    form.member_ids = form.member_ids.filter((item) => item !== id)
    return
  }

  form.member_ids = [...form.member_ids, id]
}

function submit() {
  emit('submit', {
    name: form.name,
    description: form.description || null,
    member_ids: form.member_ids,
  })
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <div>
      <label class="mb-1 block text-sm font-medium text-slate-700">Name</label>
      <input
        v-model="form.name"
        class="w-full rounded-lg border border-slate-300 px-3 py-2"
        type="text"
      />
      <p v-if="errors.name?.[0]" class="mt-1 text-sm text-rose-600">{{ errors.name[0] }}</p>
    </div>

    <div>
      <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
      <textarea
        v-model="form.description"
        class="min-h-28 w-full rounded-lg border border-slate-300 px-3 py-2"
      />
      <p v-if="errors.description?.[0]" class="mt-1 text-sm text-rose-600">{{ errors.description[0] }}</p>
    </div>

    <div>
      <p class="mb-2 text-sm font-medium text-slate-700">Members</p>
      <div class="grid gap-2 sm:grid-cols-2">
        <template v-for="user in users"
                  :key="user.id">
        <label v-if="user.id !== project?.owner?.id"
          class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2"
        >
          <input
            :checked="form.member_ids.includes(user.id)"
            type="checkbox"
            @change="toggleMember(user.id)"
          />
          <span class="text-sm">{{ user.name }} <span class="text-slate-500">({{ user.email }})</span></span>
        </label>
        </template>
      </div>
      <p v-if="errors.member_ids?.[0]" class="mt-1 text-sm text-rose-600">{{ errors.member_ids[0] }}</p>
    </div>

    <div class="flex justify-end">
      <button
        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white disabled:opacity-60"
        :disabled="saving"
        type="submit"
      >
        {{ saving ? 'Saving...' : 'Save project' }}
      </button>
    </div>
  </form>
</template>
