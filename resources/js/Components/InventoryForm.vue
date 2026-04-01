<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    inventory: { type: Object, default: null },
    submitUrl: String,
    method:    { type: String, default: 'post' },
})

const form = useForm({
    quantity:          props.inventory?.quantity          ?? 0,
    reorder_level:     props.inventory?.reorder_level     ?? 10,
    location:          props.inventory?.location          ?? '',
    last_restocked_at: props.inventory?.last_restocked_at ?? '',
})

function submit() {
    if (props.method === 'put') {
        form.put(props.submitUrl)
    } else {
        form.post(props.submitUrl)
    }
}
</script>

<template>
    <form @submit.prevent="submit" class="card p-6 max-w-2xl space-y-5">

        <!-- Quantity -->
        <div>
            <label class="label">Current Quantity <span class="text-red-500">*</span></label>
            <input v-model.number="form.quantity" type="number" min="0" class="input" placeholder="0" />
            <p v-if="form.errors.quantity" class="mt-1 text-xs text-red-600">{{ form.errors.quantity }}</p>
        </div>

        <!-- Reorder Level -->
        <div>
            <label class="label">Reorder Level <span class="text-red-500">*</span></label>
            <input v-model.number="form.reorder_level" type="number" min="0" class="input" placeholder="10" />
            <p class="mt-1 text-xs text-gray-500">Alert when stock reaches this level</p>
            <p v-if="form.errors.reorder_level" class="mt-1 text-xs text-red-600">{{ form.errors.reorder_level }}</p>
        </div>

        <!-- Location -->
        <div>
            <label class="label">Storage Location <span class="text-red-500">*</span></label>
            <input v-model="form.location" type="text" class="input" placeholder="Warehouse A - Shelf 1" />
            <p v-if="form.errors.location" class="mt-1 text-xs text-red-600">{{ form.errors.location }}</p>
        </div>

        <!-- Last Restocked -->
        <div>
            <label class="label">Last Restocked Date</label>
            <input v-model="form.last_restocked_at" type="datetime-local" class="input" />
            <p class="mt-1 text-xs text-gray-500">Optional: When was this item last restocked?</p>
            <p v-if="form.errors.last_restocked_at" class="mt-1 text-xs text-red-600">{{ form.errors.last_restocked_at }}</p>
        </div>

        <!-- Stock Status -->
        <div v-if="form.quantity <= form.reorder_level" class="p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span class="text-sm font-medium text-red-800">Low Stock Alert</span>
            </div>
            <p class="text-sm text-red-700 mt-1">
                Current quantity ({{ form.quantity }}) is at or below reorder level ({{ form.reorder_level }})
            </p>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
            <button type="submit" class="btn-primary" :disabled="form.processing">
                <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Update Inventory
            </button>
            <a href="/inventories" class="btn-secondary">Cancel</a>
        </div>
    </form>
</template>
