<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-lg font-bold text-ui-text">
                Dashboard
            </h2>
        </template>

        <div class="px-6 py-8 sm:px-10">
            <div class="mx-auto max-w-3xl">
                <div
                    class="rounded-xl border border-ui-border bg-ui-surface p-6 shadow-sm"
                >
                    <p class="text-sm text-ui-muted">
                        You're logged in.
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
