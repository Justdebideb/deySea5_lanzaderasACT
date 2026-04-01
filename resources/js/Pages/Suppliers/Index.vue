<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    suppliers: Object,
})

function destroy(id) {
    if (confirm('Delete this supplier? All related products will also be removed.')) {
        router.delete(`/suppliers/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <template #title>Suppliers</template>
        <template #actions>
            <Link href="/suppliers/create" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Supplier
            </Link>
        </template>

        <div class="card overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">#</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Name</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Email</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Phone</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Products</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="s in suppliers.data" :key="s.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 text-gray-400 font-mono text-xs">{{ s.id }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ s.name }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ s.email }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ s.phone }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ s.products_count }}</td>
                        <td class="px-5 py-3">
                            <span :class="s.status === 'active' ? 'badge-active' : 'badge-inactive'">
                                {{ s.status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <Link :href="`/suppliers/${s.id}`"       class="btn-secondary text-xs px-3 py-1.5">View</Link>
                                <Link :href="`/suppliers/${s.id}/edit`"  class="btn-secondary text-xs px-3 py-1.5">Edit</Link>
                                <button @click="destroy(s.id)"          class="btn-danger   text-xs px-3 py-1.5">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!suppliers.data.length">
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">No suppliers found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="suppliers.links" class="mt-5" />
    </AppLayout>
</template>
