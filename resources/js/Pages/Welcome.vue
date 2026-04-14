<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

const page = usePage();

const user = computed(() => page.props.auth?.user);

const highlights = [
    {
        title: 'Capture quickly',
        text: 'Add a line in seconds, then refine when you have a moment.',
    },
    {
        title: 'Lightweight states',
        text: 'To-do, in progress, and done keep everyone aligned without noise.',
    },
    {
        title: 'Your own rhythm',
        text: 'Inspired by inbox-first tools—built as Qtech, not a clone.',
    },
];
</script>

<template>
    <Head title="Qtech — tasks" />

    <div class="min-h-screen bg-ui-canvas text-ui-text">
        <header
            class="border-b border-ui-border bg-ui-surface/95 backdrop-blur-sm"
        >
            <div
                class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8"
            >
                <Link
                    href="/"
                    class="flex items-center gap-2.5"
                >
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-ui-accent text-white shadow-sm"
                    >
                        <ApplicationLogo
                            class="h-5 w-5 fill-current text-white"
                        />
                    </span>
                    <span class="text-sm font-bold tracking-tight text-ui-text">
                        Qtech
                    </span>
                </Link>
                <nav class="flex items-center gap-2">
                    <template v-if="user">
                        <Link
                            :href="route('tasks.index')"
                            class="rounded-md bg-ui-accent px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-ui-accentHover"
                        >
                            Open app
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            v-if="canLogin"
                            :href="route('login')"
                            class="hidden rounded-md px-3 py-2 text-sm font-medium text-ui-muted transition hover:bg-ui-sidebar hover:text-ui-text sm:inline-block"
                        >
                            Log in
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-md bg-ui-accent px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-ui-accentHover"
                        >
                            Sign up
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main>
            <section
                class="relative overflow-hidden border-b border-ui-border bg-gradient-to-b from-ui-sidebar via-ui-surface to-ui-canvas pb-16 pt-12 sm:pb-20 sm:pt-16"
            >
                <div
                    class="pointer-events-none absolute -right-24 top-0 h-72 w-72 rounded-full bg-ui-accent/10 blur-3xl"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute left-1/4 top-24 h-40 w-40 rounded-full bg-teal-400/10 blur-2xl"
                    aria-hidden="true"
                />
                <div
                    class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"
                >
                    <p class="text-xs font-semibold uppercase tracking-widest text-ui-muted">
                        Task workspace
                    </p>
                    <h1
                        class="mt-3 max-w-2xl text-3xl font-bold leading-tight tracking-tight text-ui-text sm:text-4xl lg:text-[2.5rem] lg:leading-[1.12]"
                    >
                        A calm list for everything on your plate.
                    </h1>
                    <p class="mt-5 max-w-lg text-sm leading-relaxed text-ui-muted sm:text-base">
                        Same clarity as inbox-style apps you know—reimagined for
                        Qtech with open space, coral accents, and zero clutter.
                    </p>
                    <div
                        class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center"
                    >
                        <Link
                            v-if="user"
                            :href="route('tasks.index')"
                            class="inline-flex w-fit items-center justify-center rounded-md bg-ui-text px-5 py-2.5 text-sm font-bold text-ui-surface shadow-md transition hover:bg-ui-text/90"
                        >
                            Go to tasks
                        </Link>
                        <template v-else>
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="inline-flex w-fit items-center justify-center rounded-md bg-ui-accent px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-ui-accentHover"
                            >
                                Create account
                            </Link>
                            <Link
                                v-if="canLogin"
                                :href="route('login')"
                                class="inline-flex w-fit items-center justify-center rounded-md border border-ui-border bg-ui-surface px-5 py-2.5 text-sm font-semibold text-ui-text shadow-sm transition hover:bg-ui-sidebar"
                            >
                                Log in
                            </Link>
                        </template>
                    </div>
                </div>
            </section>

            <section
                class="mx-auto grid max-w-6xl gap-6 px-4 py-14 sm:grid-cols-3 sm:gap-8 sm:px-6 lg:px-8"
            >
                <article
                    v-for="item in highlights"
                    :key="item.title"
                    class="rounded-xl border border-ui-border bg-ui-surface p-5 shadow-sm"
                >
                    <h3 class="text-sm font-bold text-ui-text">
                        {{ item.title }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-ui-muted">
                        {{ item.text }}
                    </p>
                </article>
            </section>

            <section
                class="border-y border-ui-border bg-ui-surface py-14 sm:py-16"
            >
                <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
                    <h2 class="text-2xl font-bold tracking-tight text-ui-text sm:text-3xl">
                        Start in under a minute.
                    </h2>
                    <p class="mt-2 text-sm text-ui-muted sm:text-base">
                        Sign up or log in and add your first task.
                    </p>
                    <div
                        class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row"
                    >
                        <Link
                            v-if="user"
                            :href="route('tasks.index')"
                            class="inline-flex rounded-md bg-ui-accent px-6 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-ui-accentHover"
                        >
                            Open tasks
                        </Link>
                        <Link
                            v-else-if="canRegister"
                            :href="route('register')"
                            class="inline-flex rounded-md bg-ui-accent px-6 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-ui-accentHover"
                        >
                            Sign up
                        </Link>
                        <Link
                            v-else-if="canLogin"
                            :href="route('login')"
                            class="inline-flex rounded-md border border-ui-border bg-ui-surface px-6 py-2.5 text-sm font-semibold text-ui-text shadow-sm transition hover:bg-ui-sidebar"
                        >
                            Log in
                        </Link>
                    </div>
                </div>
            </section>
        </main>

        <footer
            class="border-t border-ui-border bg-ui-sidebar py-5 text-center text-xs text-ui-muted"
        >
            Laravel {{ laravelVersion }} · PHP {{ phpVersion }}
        </footer>
    </div>
</template>
