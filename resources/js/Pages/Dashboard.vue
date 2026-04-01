<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    stats: {
        type: Object,
        default: () => ({
            suppliers: 0, products: 0, inventories: 0, lowStock: 0
        })
    }
})
</script>

<template>
    <AppLayout>
        <template #title>Dashboard</template>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="card p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Suppliers</p>
                <p class="text-3xl font-bold text-brand-600 mt-1">{{ stats.suppliers }}</p>
                <Link href="/suppliers" class="text-xs text-brand-600 hover:underline mt-2 inline-block">View all →</Link>
            </div>
            <div class="card p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Products</p>
                <p class="text-3xl font-bold text-brand-600 mt-1">{{ stats.products }}</p>
                <Link href="/products" class="text-xs text-brand-600 hover:underline mt-2 inline-block">View all →</Link>
            </div>
            <div class="card p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Inventory Records</p>
                <p class="text-3xl font-bold text-brand-600 mt-1">{{ stats.inventories }}</p>
                <Link href="/inventories" class="text-xs text-brand-600 hover:underline mt-2 inline-block">View all →</Link>
            </div>
            <div class="card p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Low Stock Alerts</p>
                <p class="text-3xl font-bold mt-1" :class="stats.lowStock > 0 ? 'text-red-500' : 'text-emerald-500'">
                    {{ stats.lowStock }}
                </p>
                <Link href="/inventories" class="text-xs text-red-500 hover:underline mt-2 inline-block">Review →</Link>
            </div>
        </div>

        <!-- Quick links -->
        <div class="card p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Quick Actions</h2>
            <div class="flex flex-wrap gap-3">
                <Link href="/suppliers/create" class="btn-primary">+ Add Supplier</Link>
                <Link href="/products/create"  class="btn-primary">+ Add Product</Link>
                <Link href="/inventories"      class="btn-secondary">Manage Inventory</Link>
            </div>
        </div>

        <!-- API Reference -->
        <div class="card p-6 mt-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Public API Endpoints</h2>
            <div class="space-y-2 font-mono text-xs">
                <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-emerald-600 font-bold">GET</span>
                    <span class="text-gray-700">/api/products</span>
                    <span class="text-gray-400 ml-auto">Paginated product list</span>
                </div>
                <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-emerald-600 font-bold">GET</span>
                    <span class="text-gray-700">/api/products/{id}</span>
                    <span class="text-gray-400 ml-auto">Single product + inventory</span>
                </div>
                <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-emerald-600 font-bold">GET</span>
                    <span class="text-gray-700">/api/suppliers</span>
                    <span class="text-gray-400 ml-auto">All active suppliers</span>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
