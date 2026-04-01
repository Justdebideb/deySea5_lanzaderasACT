<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import SupplierForm from '@/Components/SupplierForm.vue'

const props = defineProps({ supplier: Object })
</script>

<template>
    <AppLayout>
        <template #title>Edit Supplier — {{ supplier.name }}</template>
        <SupplierForm
            :supplier="supplier"
            :submit-url="`/suppliers/${supplier.id}`"
            method="put"
        />
    </AppLayout>
</template>
