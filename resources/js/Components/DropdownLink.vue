<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="block w-full px-3 py-2.5 text-start text-sm text-ui-text transition hover:bg-ui-sidebarHover focus:bg-ui-sidebarHover focus:outline-none"
    >
        <slot />
    </Link>
</template>
