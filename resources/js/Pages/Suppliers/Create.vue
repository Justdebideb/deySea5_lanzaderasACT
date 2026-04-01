<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import SupplierForm from '@/Components/SupplierForm.vue'
</script>

<template>
    <AppLayout>
        <template #title>Add Supplier</template>
        <SupplierForm submit-url="/suppliers" method="post" />
    </AppLayout>
</template>
