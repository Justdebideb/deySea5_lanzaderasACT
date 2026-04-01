<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    supplier: { type: Object, default: null },
    submitUrl: String,
    method:    { type: String, default: 'post' },
})

const form = useForm({
    name:    props.supplier?.name    ?? '',
    email:   props.supplier?.email   ?? '',
    phone:   props.supplier?.phone   ?? '',
    address: props.supplier?.address ?? '',
    status:  props.supplier?.status  ?? 'active',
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

        <!-- Name -->
        <div>
            <label class="label">Supplier Name <span class="text-red-500">*</span></label>
            <input v-model="form.name" type="text" class="input" placeholder="Acme Corp" />
            <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
        </div>

        <!-- Email -->
        <div>
            <label class="label">Email <span class="text-red-500">*</span></label>
            <input v-model="form.email" type="email" class="input" placeholder="contact@supplier.com" />
            <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
        </div>

        <!-- Phone -->
        <div>
            <label class="label">Phone <span class="text-red-500">*</span></label>
            <input v-model="form.phone" type="text" class="input" placeholder="+1 555 000 0000" />
            <p v-if="form.errors.phone" class="mt-1 text-xs text-red-600">{{ form.errors.phone }}</p>
        </div>

        <!-- Address -->
        <div>
            <label class="label">Address <span class="text-red-500">*</span></label>
            <textarea v-model="form.address" rows="3" class="input resize-none" placeholder="Full mailing address" />
            <p v-if="form.errors.address" class="mt-1 text-xs text-red-600">{{ form.errors.address }}</p>
        </div>

        <!-- Status -->
        <div>
            <label class="label">Status</label>
            <select v-model="form.status" class="input">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <p v-if="form.errors.status" class="mt-1 text-xs text-red-600">{{ form.errors.status }}</p>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
            <button type="submit" class="btn-primary" :disabled="form.processing">
                <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                {{ supplier ? 'Update Supplier' : 'Create Supplier' }}
            </button>
            <a href="/suppliers" class="btn-secondary">Cancel</a>
        </div>
    </form>
</template>
