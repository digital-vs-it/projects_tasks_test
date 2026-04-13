<script setup>
const props = defineProps({
  meta: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['change'])
</script>

<template>
  <div v-if="meta.last_page > 1" class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
    <p class="text-sm text-slate-500">
      Page {{ meta.current_page }} of {{ meta.last_page }}
    </p>

    <div class="flex gap-2">
      <button
        class="rounded-lg border border-slate-300 px-3 py-2 text-sm disabled:cursor-not-allowed disabled:opacity-50"
        :disabled="meta.current_page <= 1"
        type="button"
        @click="emit('change', meta.current_page - 1)"
      >
        Previous
      </button>
      <button
        class="rounded-lg border border-slate-300 px-3 py-2 text-sm disabled:cursor-not-allowed disabled:opacity-50"
        :disabled="meta.current_page >= meta.last_page"
        type="button"
        @click="emit('change', meta.current_page + 1)"
      >
        Next
      </button>
    </div>
  </div>
</template>
