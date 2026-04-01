<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

const endpoints = [
    {
        method: 'GET',
        path: '/api/products',
        description: 'Returns paginated list of all products with supplier & inventory information',
        parameters: [
            { name: 'per_page', type: 'number', description: 'Number of items per page (default: 15)' },
            { name: 'page', type: 'number', description: 'Page number' },
            { name: 'category', type: 'string', description: 'Filter by product category' },
            { name: 'search', type: 'string', description: 'Search by product name' }
        ],
        example: 'GET /api/products?per_page=10&category=Electronics&search=laptop'
    },
    {
        method: 'GET',
        path: '/api/products/{id}',
        description: 'Returns a single product with full supplier and inventory details',
        parameters: [
            { name: 'id', type: 'number', description: 'Product ID' }
        ],
        example: 'GET /api/products/123'
    },
    {
        method: 'GET',
        path: '/api/suppliers',
        description: 'Returns all active suppliers with product counts',
        parameters: [],
        example: 'GET /api/suppliers'
    }
]
</script>

<template>
    <AppLayout>
        <template #title>API Documentation</template>

        <div class="prose prose-brand max-w-none">
            <div class="card p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Public API Documentation</h1>
                <p class="text-gray-600 mb-8">This API provides public access to product and supplier data. No authentication is required.</p>

                <div class="space-y-8">
                    <div v-for="(endpoint, index) in endpoints" :key="index" class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center gap-3">
                                <span 
                                    class="px-3 py-1 rounded text-sm font-bold text-white"
                                    :class="endpoint.method === 'GET' ? 'bg-emerald-600' : 'bg-blue-600'"
                                >
                                    {{ endpoint.method }}
                                </span>
                                <code class="text-lg font-mono text-gray-900">{{ endpoint.path }}</code>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <p class="text-gray-700 mb-4">{{ endpoint.description }}</p>
                            
                            <div v-if="endpoint.parameters.length > 0" class="mb-4">
                                <h3 class="text-sm font-semibold text-gray-900 mb-2">Parameters:</h3>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="text-left text-gray-600">
                                                <th class="pb-2">Name</th>
                                                <th class="pb-2">Type</th>
                                                <th class="pb-2">Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="param in endpoint.parameters" :key="param.name" class="border-t border-gray-200">
                                                <td class="py-2 font-mono text-gray-900">{{ param.name }}</td>
                                                <td class="py-2 text-gray-600">{{ param.type }}</td>
                                                <td class="py-2 text-gray-700">{{ param.description }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900 mb-2">Example:</h3>
                                <div class="bg-gray-900 text-gray-100 rounded-lg p-4 font-mono text-sm">
                                    {{ endpoint.example }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="text-sm font-semibold text-blue-900 mb-2">Response Format</h3>
                    <p class="text-sm text-blue-800 mb-2">All endpoints return a consistent JSON response format:</p>
                    <pre class="bg-blue-900 text-blue-100 p-3 rounded text-xs overflow-x-auto"><code>{
    "status": "success",
    "data": {
        // Response data here
    }
}</code></pre>
                </div>

                <div class="mt-6">
                    <Link href="/dashboard" class="btn-secondary">
                        ← Back to Dashboard
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
