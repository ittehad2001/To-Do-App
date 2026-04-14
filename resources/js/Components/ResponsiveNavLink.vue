<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
    },
});

const classes = computed(() =>
    props.active
        ? 'block w-full rounded-md bg-ui-sidebarActive px-3 py-2 text-start text-sm font-semibold text-ui-accent'
        : 'block w-full rounded-md px-3 py-2 text-start text-sm text-ui-text transition hover:bg-ui-sidebarHover',
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
