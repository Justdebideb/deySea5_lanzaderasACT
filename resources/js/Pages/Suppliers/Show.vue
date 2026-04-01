<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({ supplier: Object })
</script>

<template>
    <AppLayout>
        <template #title>{{ supplier.name }}</template>
        <template #actions>
            <Link :href="`/suppliers/${supplier.id}/edit`" class="btn-secondary">Edit</Link>
        </template>

        <!-- Details card -->
        <div class="card p-6 max-w-2xl mb-6">
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-gray-500">Email</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ supplier.email }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Phone</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ supplier.phone }}</dd>
                </div>
                <div class="col-span-2">
                    <dt class="text-gray-500">Address</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ supplier.address }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Status</dt>
                    <dd class="mt-0.5">
                        <span :class="supplier.status === 'active' ? 'badge-active' : 'badge-inactive'">
                            {{ supplier.status }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Products list -->
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Products ({{ supplier.products?.length ?? 0 }})</h2>
        <div class="card overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Product</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">SKU</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Category</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Price</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="p in supplier.products" :key="p.id" class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-900">
                            <Link :href="`/products/${p.id}`" class="hover:text-brand-600">{{ p.name }}</Link>
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ p.sku }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ p.category }}</td>
                        <td class="px-5 py-3 text-gray-600">${{ Number(p.price).toFixed(2) }}</td>
                        <td class="px-5 py-3">
                            <span :class="p.inventory?.low_stock ? 'badge-low' : 'badge-ok'">
                                {{ p.inventory?.quantity ?? 0 }} units
                            </span>
                        </td>
                    </tr>
                    <tr v-if="!supplier.products?.length">
                        <td colspan="5" class="px-5 py-8 text-center text-gray-400">No products yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
