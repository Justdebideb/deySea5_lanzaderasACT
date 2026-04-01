<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import InventoryForm from '@/Components/InventoryForm.vue'

const props = defineProps({ 
    inventory: Object 
})
</script>

<template>
    <AppLayout>
        <template #title>
            Adjust Inventory — {{ inventory.product?.name }}
        </template>

        <div class="max-w-2xl">
            <!-- Product info header -->
            <div class="card bg-gradient-to-r from-brand-50 to-blue-50 border-brand-200 mb-6">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 mb-2">{{ inventory.product?.name }}</h2>
                            <p class="text-sm text-gray-600 mb-1">SKU: <span class="font-mono">{{ inventory.product?.sku }}</span></p>
                            <p class="text-sm text-gray-600">Supplier: {{ inventory.product?.supplier?.name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500 mb-1">Current Status</p>
                            <span :class="inventory.low_stock ? 'badge-low' : 'badge-ok'">
                                {{ inventory.low_stock ? '⚠ Low Stock' : '✓ In Stock' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <InventoryForm 
                :inventory="inventory"
                :submit-url="`/inventories/${inventory.id}`"
                method="put"
            />
        </div>
    </AppLayout>
</template>
