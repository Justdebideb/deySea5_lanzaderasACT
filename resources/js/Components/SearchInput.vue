<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: 'Search...' },
    debounce: { type: Number, default: 300 }
})

const emit = defineEmits(['update:modelValue'])

const localValue = ref(props.modelValue)

let timeout
watch(localValue, (newValue) => {
    clearTimeout(timeout)
    timeout = setTimeout(() => {
        emit('update:modelValue', newValue)
    }, props.debounce)
})

watch(() => props.modelValue, (newValue) => {
    if (newValue !== localValue.value) {
        localValue.value = newValue
    }
})
</script>

<template>
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <input
            v-model="localValue"
            type="text"
            :placeholder="placeholder"
            class="input pl-10"
        />
    </div>
</template>
