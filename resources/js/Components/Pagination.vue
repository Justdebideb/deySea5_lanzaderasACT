<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    links: Array,
})
</script>

<template>
    <nav v-if="links && links.length > 3" class="flex items-center justify-center gap-1">
        <template v-for="link in links" :key="link.label">
            <Link
                v-if="link.url"
                :href="link.url"
                class="px-3 py-1.5 text-sm rounded-lg border transition-colors"
                :class="link.active
                    ? 'bg-brand-600 border-brand-600 text-white font-medium'
                    : 'border-gray-200 text-gray-600 hover:bg-gray-50'"
                v-html="link.label"
            />
            <span
                v-else
                class="px-3 py-1.5 text-sm rounded-lg border border-gray-100 text-gray-300 cursor-not-allowed"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
