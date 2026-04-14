<script setup>
import { ref, watch } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const sidebarOpen = ref(false);

const tasksHref = () => `${route('tasks.index')}#compose`;

watch(
    () => page.url,
    () => {
        sidebarOpen.value = false;
    },
);
</script>

<template>
    <div class="min-h-screen bg-ui-canvas font-sans text-ui-text antialiased">
        <div
            v-show="sidebarOpen"
            class="fixed inset-0 z-40 bg-black/25 sm:hidden"
            aria-hidden="true"
            @click="sidebarOpen = false"
        />

        <div class="flex min-h-screen">
            <aside
                class="fixed bottom-0 left-0 top-0 z-50 flex w-[min(100%,280px)] max-w-[280px] -translate-x-full flex-col border-r border-ui-sidebarLine bg-ui-sidebar transition-transform duration-200 ease-out sm:static sm:z-0 sm:w-60 sm:max-w-none sm:translate-x-0"
                :class="{ 'translate-x-0': sidebarOpen }"
            >
                <div
                    class="flex items-center justify-end border-b border-ui-sidebarLine px-2 py-2 sm:hidden"
                >
                    <button
                        type="button"
                        class="rounded-md p-2 text-ui-muted transition hover:bg-ui-sidebarHover hover:text-ui-text"
                        aria-label="Close menu"
                        @click="sidebarOpen = false"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <div class="border-b border-ui-sidebarLine px-2 py-3">
                    <Dropdown
                        align="left"
                        width="56"
                    >
                        <template #trigger>
                            <button
                                type="button"
                                class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-left transition hover:bg-ui-sidebarHover focus:outline-none focus-visible:ring-2 focus-visible:ring-ui-accent/25"
                            >
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ui-border text-xs font-bold text-ui-text"
                                >
                                    {{
                                        $page.props.auth.user.name
                                            .charAt(0)
                                            .toUpperCase()
                                    }}
                                </span>
                                <span
                                    class="min-w-0 flex-1 truncate text-sm font-semibold text-ui-text"
                                >
                                    {{ $page.props.auth.user.name }}
                                </span>
                                <svg
                                    class="h-4 w-4 shrink-0 text-ui-muted"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">
                                Settings
                            </DropdownLink>
                            <DropdownLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>

                <div class="px-2 py-3">
                    <Link
                        :href="tasksHref()"
                        class="flex items-center gap-2 rounded-md px-2 py-2 text-sm font-semibold text-ui-accent transition hover:bg-ui-accentWash/60"
                        @click="sidebarOpen = false"
                    >
                        <span
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-ui-accent text-sm font-bold leading-none text-white"
                            aria-hidden="true"
                        >
                            +
                        </span>
                        Add task
                    </Link>
                </div>

                <nav class="flex-1 space-y-0.5 overflow-y-auto px-2 pb-4">
                    <NavLink
                        :href="route('tasks.index')"
                        :active="route().current('tasks.*')"
                        @click="sidebarOpen = false"
                    >
                        <svg
                            class="h-[18px] w-[18px] shrink-0 opacity-55"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.75"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4m16 0h-2M4 13h2m0 0V9a2 2 0 012-2h2m12 4V9a2 2 0 00-2-2h-2"
                            />
                        </svg>
                        <span>Tasks</span>
                    </NavLink>
                </nav>

                <div
                    class="mt-auto border-t border-ui-sidebarLine px-3 py-3 text-[11px] leading-relaxed text-ui-muted"
                >
                    <p class="font-medium text-ui-text/80">Qtech</p>
                    <p class="mt-0.5 opacity-90">Capture now, organize anytime.</p>
                </div>
            </aside>

            <div
                class="flex min-h-screen min-w-0 flex-1 flex-col bg-ui-surface"
            >
                <div
                    class="flex h-12 shrink-0 items-center gap-3 border-b border-ui-sidebarLine bg-ui-sidebar px-3 sm:hidden"
                >
                    <button
                        type="button"
                        class="rounded-md p-2 text-ui-text transition hover:bg-ui-sidebarHover"
                        aria-label="Open menu"
                        @click="sidebarOpen = true"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                        </svg>
                    </button>
                    <span class="text-sm font-semibold text-ui-text">Qtech</span>
                </div>

                <header
                    v-if="$slots.header"
                    class="shrink-0 border-b border-ui-border px-6 py-4 sm:px-10"
                >
                    <slot name="header" />
                </header>

                <main class="min-h-0 flex-1 bg-ui-surface">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
