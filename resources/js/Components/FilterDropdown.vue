<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    options: { type: Array, required: true },
    modelValue: { type: [String, Number], default: '' },
    placeholder: { type: String, default: 'Select filter...' },
    label: { type: String, default: '' }
})

const emit = defineEmits(['update:modelValue'])

const isOpen = ref(false)
const selectedOption = computed(() => {
    return props.options.find(option => option.value === props.modelValue)
})

function selectOption(option) {
    emit('update:modelValue', option.value)
    isOpen.value = false
}

function toggleDropdown() {
    isOpen.value = !isOpen.value
}

function closeDropdown() {
    isOpen.value = false
}
</script>

<template>
    <div class="relative" v-click-outside="closeDropdown">
        <label v-if="label" class="label">{{ label }}</label>
        <button
            @click="toggleDropdown"
            type="button"
            class="input text-left flex items-center justify-between"
        >
            <span :class="modelValue ? 'text-gray-900' : 'text-gray-500'">
                {{ selectedOption?.label || placeholder }}
            </span>
            <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        
        <div
            v-if="isOpen"
            class="absolute z-10 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-auto animate-slide-up"
        >
            <div class="py-1">
                <button
                    v-for="option in options"
                    :key="option.value"
                    @click="selectOption(option)"
                    type="button"
                    class="w-full px-3 py-2 text-left text-sm hover:bg-gray-50 focus:bg-gray-50 focus:outline-none"
                    :class="{ 'bg-brand-50 text-brand-700': modelValue === option.value }"
                >
                    {{ option.label }}
                </button>
            </div>
        </div>
    </div>
</template>
