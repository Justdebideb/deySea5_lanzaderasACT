<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product:    { type: Object, default: null },
    suppliers:  { type: Array,  default: () => [] },
    submitUrl:  String,
    method:     { type: String, default: 'post' },
})

const form = useForm({
    supplier_id: props.product?.supplier_id ?? '',
    name:        props.product?.name        ?? '',
    sku:         props.product?.sku         ?? '',
    description: props.product?.description ?? '',
    price:       props.product?.price       ?? '',
    category:    props.product?.category    ?? '',
})

const categories = [
    'Electronics', 'Office Supplies', 'Furniture', 'Machinery',
    'Raw Materials', 'Packaging', 'Safety Equipment', 'Tools',
    'Chemicals', 'Apparel',
]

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

        <!-- Supplier -->
        <div>
            <label class="label">Supplier <span class="text-red-500">*</span></label>
            <select v-model="form.supplier_id" class="input">
                <option value="" disabled>Select a supplier…</option>
                <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
            </select>
            <p v-if="form.errors.supplier_id" class="mt-1 text-xs text-red-600">{{ form.errors.supplier_id }}</p>
        </div>

        <!-- Name -->
        <div>
            <label class="label">Product Name <span class="text-red-500">*</span></label>
            <input v-model="form.name" type="text" class="input" placeholder="Widget XL Pro" />
            <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
        </div>

        <!-- SKU -->
        <div>
            <label class="label">SKU <span class="text-red-500">*</span></label>
            <input v-model="form.sku" type="text" class="input font-mono" placeholder="AB-1234-XY" />
            <p v-if="form.errors.sku" class="mt-1 text-xs text-red-600">{{ form.errors.sku }}</p>
        </div>

        <!-- Category & Price -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="label">Category <span class="text-red-500">*</span></label>
                <select v-model="form.category" class="input">
                    <option value="" disabled>Pick category…</option>
                    <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                </select>
                <p v-if="form.errors.category" class="mt-1 text-xs text-red-600">{{ form.errors.category }}</p>
            </div>
            <div>
                <label class="label">Price ($) <span class="text-red-500">*</span></label>
                <input v-model="form.price" type="number" step="0.01" min="0" class="input" placeholder="0.00" />
                <p v-if="form.errors.price" class="mt-1 text-xs text-red-600">{{ form.errors.price }}</p>
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="label">Description</label>
            <textarea v-model="form.description" rows="3" class="input resize-none" placeholder="Optional product description…" />
            <p v-if="form.errors.description" class="mt-1 text-xs text-red-600">{{ form.errors.description }}</p>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
            <button type="submit" class="btn-primary" :disabled="form.processing">
                <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                {{ product ? 'Update Product' : 'Create Product' }}
            </button>
            <a href="/products" class="btn-secondary">Cancel</a>
        </div>
    </form>
</template>
