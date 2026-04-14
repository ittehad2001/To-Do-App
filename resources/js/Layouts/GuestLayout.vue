<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-ui-canvas px-4 py-12 sm:px-6"
    >
        <div>
            <Link
                href="/"
                class="group flex flex-col items-center gap-2"
            >
                <span
                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-ui-accent text-white shadow-md shadow-ui-accent/25 transition group-hover:bg-ui-accentHover"
                >
                    <ApplicationLogo
                        class="h-6 w-6 fill-current text-white"
                    />
                </span>
                <span class="text-sm font-semibold text-ui-text">Qtech</span>
            </Link>
        </div>

        <div class="mt-8 w-full max-w-md">
            <div
                class="rounded-xl border border-ui-border bg-ui-surface p-8 shadow-popover sm:p-10"
            >
                <slot />
            </div>
        </div>
    </div>
</template>
