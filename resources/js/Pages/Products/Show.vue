<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({ product: Object })
</script>

<template>
    <AppLayout>
        <template #title>{{ product.name }}</template>
        <template #actions>
            <Link :href="`/products/${product.id}/edit`" class="btn-secondary">Edit</Link>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-4xl">

            <!-- Product details -->
            <div class="card p-6">
                <h2 class="text-sm font-semibold text-gray-700 mb-4">Product Details</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">SKU</dt>
                        <dd class="font-mono font-medium text-gray-800">{{ product.sku }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Category</dt>
                        <dd class="text-gray-800">{{ product.category }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Price</dt>
                        <dd class="font-semibold text-gray-900">${{ Number(product.price).toFixed(2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Supplier</dt>
                        <dd>
                            <Link :href="`/suppliers/${product.supplier?.id}`" class="text-brand-600 hover:underline">
                                {{ product.supplier?.name }}
                            </Link>
                        </dd>
                    </div>
                </dl>
                <p v-if="product.description" class="mt-4 text-sm text-gray-600 border-t border-gray-100 pt-4">
                    {{ product.description }}
                </p>
            </div>

            <!-- Inventory details -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-semibold text-gray-700">Inventory</h2>
                    <Link
                        v-if="product.inventory"
                        :href="`/inventories/${product.inventory.id}/edit`"
                        class="text-xs text-brand-600 hover:underline"
                    >
                        Adjust →
                    </Link>
                </div>
                <div v-if="product.inventory" class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Quantity on hand</dt>
                        <dd>
                            <span :class="product.inventory.low_stock ? 'badge-low' : 'badge-ok'">
                                {{ product.inventory.quantity }} units
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Reorder level</dt>
                        <dd class="text-gray-800">{{ product.inventory.reorder_level }} units</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Location</dt>
                        <dd class="text-gray-800">{{ product.inventory.location }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Last restocked</dt>
                        <dd class="text-gray-600">
                            {{ product.inventory.last_restocked_at
                                ? new Date(product.inventory.last_restocked_at).toLocaleDateString()
                                : 'Never' }}
                        </dd>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-400">No inventory record.</p>
            </div>
        </div>
    </AppLayout>
</template>
