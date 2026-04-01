<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import ProductForm from '@/Components/ProductForm.vue'

defineProps({ product: Object, suppliers: Array })
</script>

<template>
    <AppLayout>
        <template #title>Edit Product — {{ product.name }}</template>
        <ProductForm
            :product="product"
            :suppliers="suppliers"
            :submit-url="`/products/${product.id}`"
            method="put"
        />
    </AppLayout>
</template>
