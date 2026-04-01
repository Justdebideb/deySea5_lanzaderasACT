<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import ProductForm from '@/Components/ProductForm.vue'

defineProps({ suppliers: Array })
</script>

<template>
    <AppLayout>
        <template #title>Add Product</template>
        <ProductForm :suppliers="suppliers" submit-url="/products" method="post" />
    </AppLayout>
</template>
