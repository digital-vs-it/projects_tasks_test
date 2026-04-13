<script setup>
defineProps({
  title: {
    type: String,
    required: true,
  },
})

const emit = defineEmits(['close'])
</script>

<template>
  <div class="fixed inset-0 z-50 flex items-start justify-center bg-slate-900/50 px-4 py-10">
    <div class="w-full max-w-2xl rounded-lg bg-white shadow-xl">
      <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
        <h2 class="text-lg font-semibold">{{ title }}</h2>
        <button class="text-sm text-slate-500" type="button" @click="emit('close')">Close</button>
      </div>
      <div class="p-5">
        <slot />
      </div>
    </div>
  </div>
</template>
