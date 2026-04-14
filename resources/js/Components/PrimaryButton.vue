<script setup>
defineOptions({
    inheritAttrs: false,
});

defineProps({
    type: {
        type: String,
        default: 'submit',
    },
});
</script>

<template>
    <button
        :type="type"
        class="inline-flex w-full items-center justify-center rounded-md bg-ui-accent px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-ui-accentHover focus:outline-none focus-visible:ring-2 focus-visible:ring-ui-accent/40 focus-visible:ring-offset-2 focus-visible:ring-offset-ui-surface disabled:pointer-events-none disabled:opacity-45 sm:w-auto"
        v-bind="$attrs"
    >
        <slot />
    </button>
</template>
