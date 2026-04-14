<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
    tasks: {
        type: Array,
        required: true,
    },
    statusOptions: {
        type: Array,
        required: true,
    },
});

const page = usePage();

const filter = ref('all');
const composerOpen = ref(false);
const addTitleRef = ref(null);

const newTask = useForm({
    title: '',
    description: '',
});

const drafts = ref({});

function syncDrafts() {
    const next = {};
    for (const t of props.tasks) {
        next[t.id] = {
            title: t.title,
            description: t.description ?? '',
        };
    }
    drafts.value = next;
}

watch(
    () => props.tasks,
    () => {
        syncDrafts();
    },
    { deep: true, immediate: true },
);

const filteredTasks = computed(() => {
    if (filter.value === 'all') {
        return props.tasks;
    }
    return props.tasks.filter((t) => t.status === filter.value);
});

const counts = computed(() => ({
    all: props.tasks.length,
    pending: props.tasks.filter((t) => t.status === 'pending').length,
    in_progress: props.tasks.filter((t) => t.status === 'in_progress').length,
    completed: props.tasks.filter((t) => t.status === 'completed').length,
}));

function syncComposeFromHash() {
    if (!route().current('tasks.*')) {
        return;
    }
    if (typeof window === 'undefined') {
        return;
    }
    if (window.location.hash === '#compose') {
        composerOpen.value = true;
        nextTick(() => addTitleRef.value?.focus());
    }
}

function openComposer() {
    composerOpen.value = true;
    if (typeof window !== 'undefined') {
        const base =
            window.location.pathname + (window.location.search || '');
        window.history.replaceState(null, '', `${base}#compose`);
    }
    nextTick(() => addTitleRef.value?.focus());
}

function closeComposer() {
    composerOpen.value = false;
    if (typeof window !== 'undefined') {
        const base =
            window.location.pathname + (window.location.search || '');
        window.history.replaceState(null, '', base);
    }
}

onMounted(() => {
    syncComposeFromHash();
    window.addEventListener('hashchange', syncComposeFromHash);
});

onUnmounted(() => {
    window.removeEventListener('hashchange', syncComposeFromHash);
});

watch(
    () => page.url,
    () => {
        nextTick(syncComposeFromHash);
    },
);

function submitNew() {
    newTask.post(route('tasks.store'), {
        preserveScroll: true,
        onSuccess: () => {
            newTask.reset();
            closeComposer();
        },
    });
}

function saveTask(taskId) {
    const d = drafts.value[taskId];
    if (!d) {
        return;
    }
    router.patch(
        route('tasks.update', taskId),
        {
            title: d.title,
            description: d.description || null,
        },
        { preserveScroll: true },
    );
}

function updateStatus(taskId, status) {
    router.patch(
        route('tasks.update', taskId),
        { status },
        { preserveScroll: true },
    );
}

function toggleComplete(task) {
    const next = task.status === 'completed' ? 'pending' : 'completed';
    updateStatus(task.id, next);
}

function removeTask(taskId) {
    if (!confirm('Remove this task?')) {
        return;
    }
    router.delete(route('tasks.destroy', taskId), {
        preserveScroll: true,
    });
}

function statusLabel(value) {
    return props.statusOptions.find((o) => o.value === value)?.label ?? value;
}

const filters = [
    { value: 'all', label: 'All' },
    { value: 'pending', label: 'To-do' },
    { value: 'in_progress', label: 'In progress' },
    { value: 'completed', label: 'Done' },
];
</script>

<template>
    <Head title="Tasks" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-3xl px-4 py-6 sm:px-8 sm:py-8 lg:px-10">
            <div
                v-if="page.props.flash?.success"
                class="mb-6 flex items-center gap-2 rounded-md border border-emerald-200 bg-emerald-50/90 px-3 py-2 text-sm font-medium text-emerald-900"
                role="status"
            >
                <span
                    class="text-emerald-600"
                    aria-hidden="true"
                >
                    ✓
                </span>
                {{ page.props.flash.success }}
            </div>

            <div class="flex items-start justify-between gap-4">
                <h1
                    class="text-2xl font-bold tracking-tight text-ui-text sm:text-[1.65rem]"
                >
                    Tasks
                </h1>
                <div
                    class="hidden items-center gap-1 sm:flex"
                    aria-hidden="true"
                >
                    <span
                        class="rounded p-1.5 text-ui-muted opacity-40"
                        title="Coming soon"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h7"
                            />
                        </svg>
                    </span>
                </div>
            </div>

            <nav
                class="mt-5 flex flex-wrap gap-x-1 gap-y-1 border-b border-ui-border"
                aria-label="Filter tasks"
            >
                <button
                    v-for="f in filters"
                    :key="f.value"
                    type="button"
                    class="relative -mb-px rounded-t px-3 py-2 text-sm transition"
                    :class="
                        filter === f.value
                            ? 'font-semibold text-ui-text after:absolute after:inset-x-2 after:bottom-0 after:h-0.5 after:rounded-full after:bg-ui-accent'
                            : 'font-medium text-ui-muted hover:text-ui-text'
                    "
                    @click="filter = f.value"
                >
                    {{ f.label }}
                    <span
                        v-if="f.value !== 'all'"
                        class="ms-1 tabular-nums opacity-70"
                    >
                        {{ counts[f.value] ?? 0 }}
                    </span>
                </button>
            </nav>

            <div
                v-if="composerOpen"
                id="compose"
                class="mt-6 rounded-xl border border-ui-border bg-ui-surface p-4 shadow-popover sm:p-5"
            >
                <form
                    class="space-y-4"
                    @submit.prevent="submitNew"
                >
                    <div>
                        <TextInput
                            ref="addTitleRef"
                            id="new-title"
                            v-model="newTask.title"
                            type="text"
                            required
                            autocomplete="off"
                            placeholder="Task name"
                        />
                        <InputError
                            class="mt-1"
                            :message="newTask.errors.title"
                        />
                    </div>
                    <div>
                        <textarea
                            id="new-description"
                            v-model="newTask.description"
                            rows="2"
                            class="input-ui-textarea min-h-0 py-2"
                            placeholder="Description"
                        />
                        <InputError
                            class="mt-1"
                            :message="newTask.errors.description"
                        />
                    </div>
                    <div
                        class="flex flex-wrap items-center justify-end gap-2 border-t border-ui-border pt-3"
                    >
                        <button
                            type="button"
                            class="rounded-md border border-ui-border bg-ui-surface px-4 py-2 text-sm font-medium text-ui-text transition hover:bg-ui-sidebar"
                            @click="closeComposer"
                        >
                            Cancel
                        </button>
                        <PrimaryButton :disabled="newTask.processing">
                            Add task
                        </PrimaryButton>
                    </div>
                </form>
            </div>

            <button
                v-else
                type="button"
                class="mt-5 flex items-center gap-2 text-sm font-semibold text-ui-accent transition hover:text-ui-accentHover"
                @click="openComposer"
            >
                <span
                    class="flex h-5 w-5 items-center justify-center rounded-full bg-ui-accent text-xs font-bold text-white"
                >
                    +
                </span>
                Add task
            </button>

            <template v-if="filteredTasks.length">
                <ul
                    class="mt-6 divide-y divide-ui-border"
                    role="list"
                >
                    <li
                        v-for="task in filteredTasks"
                        :key="task.id"
                        class="flex gap-3 py-4 first:pt-2"
                    >
                        <div class="pt-0.5">
                            <input
                                type="checkbox"
                                class="h-[18px] w-[18px] rounded border-neutral-300 text-ui-accent focus:ring-ui-accent"
                                :checked="task.status === 'completed'"
                                :aria-label="
                                    task.status === 'completed'
                                        ? 'Mark as not done'
                                        : 'Mark as done'
                                "
                                @change="toggleComplete(task)"
                            />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div
                                v-if="drafts[task.id]"
                                class="space-y-1"
                            >
                                <TextInput
                                    :id="`title-${task.id}`"
                                    v-model="drafts[task.id].title"
                                    variant="ghost"
                                    type="text"
                                />
                                <textarea
                                    :id="`desc-${task.id}`"
                                    v-model="drafts[task.id].description"
                                    rows="2"
                                    class="w-full resize-y border-0 bg-transparent px-0 py-0 text-sm text-ui-muted shadow-none ring-0 placeholder:text-neutral-400 focus:ring-0"
                                    placeholder="Description"
                                />
                            </div>
                            <div
                                class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ui-muted"
                            >
                                <span>{{ statusLabel(task.status) }}</span>
                                <span class="tabular-nums">
                                    {{
                                        new Date(task.updated_at).toLocaleDateString(
                                            undefined,
                                            {
                                                month: 'short',
                                                day: 'numeric',
                                            },
                                        )
                                    }}
                                </span>
                            </div>
                        </div>
                        <div
                            class="flex shrink-0 flex-col items-end gap-2 sm:flex-row sm:items-center"
                        >
                            <select
                                class="select-ui-compact"
                                :value="task.status"
                                :aria-label="`Status for ${task.title}`"
                                @change="
                                    updateStatus(task.id, $event.target.value)
                                "
                            >
                                <option
                                    v-for="opt in statusOptions"
                                    :key="opt.value"
                                    :value="opt.value"
                                >
                                    {{ opt.label }}
                                </option>
                            </select>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    class="text-xs font-semibold text-ui-accent hover:text-ui-accentHover"
                                    @click="saveTask(task.id)"
                                >
                                    Save
                                </button>
                                <button
                                    type="button"
                                    class="rounded p-1.5 text-ui-muted transition hover:bg-red-50 hover:text-ui-danger"
                                    aria-label="Delete task"
                                    @click="removeTask(task.id)"
                                >
                                    <svg
                                        class="h-4 w-4"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.75"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </li>
                </ul>
            </template>

            <div
                v-else
                class="mt-16 flex flex-col items-center px-4 text-center sm:mt-20"
            >
                <div
                    class="relative mb-8 flex h-36 w-44 items-center justify-center"
                    aria-hidden="true"
                >
                    <div
                        class="absolute inset-0 rounded-3xl bg-gradient-to-br from-amber-100 via-orange-50 to-ui-accentWash opacity-90"
                    />
                    <div
                        class="relative flex h-24 w-28 flex-col justify-end rounded-2xl border border-white/80 bg-white/95 px-3 pb-3 shadow-md"
                    >
                        <div
                            class="mb-2 h-1.5 w-8 rounded-full bg-ui-accent/25"
                        />
                        <div class="space-y-1.5">
                            <div
                                class="h-1 rounded-full bg-ui-border"
                            />
                            <div
                                class="h-1 w-[88%] rounded-full bg-ui-border"
                            />
                            <div
                                class="h-1 w-[66%] rounded-full bg-ui-border"
                            />
                        </div>
                    </div>
                    <div
                        class="absolute -right-1 -top-1 h-8 w-8 rounded-full bg-teal-400/90 shadow-sm ring-2 ring-white"
                    />
                    <div
                        class="absolute -bottom-1 left-2 h-5 w-5 rotate-12 rounded-sm bg-violet-400/85 shadow-sm ring-2 ring-white"
                    />
                </div>
                <h2 class="text-lg font-bold text-ui-text sm:text-xl">
                    <template v-if="props.tasks.length === 0">
                        Start with one clear task
                    </template>
                    <template v-else>
                        Nothing in this view
                    </template>
                </h2>
                <p class="mt-2 max-w-sm text-sm leading-relaxed text-ui-muted">
                    <template v-if="props.tasks.length === 0">
                        Jot it down first, then shape it—same rhythm as an inbox,
                        with your own accent.
                    </template>
                    <template v-else>
                        Try another filter or
                        <button
                            type="button"
                            class="font-semibold text-ui-accent hover:underline"
                            @click="filter = 'all'"
                        >
                            show everything
                        </button>
                        .
                    </template>
                </p>
                <PrimaryButton
                    v-if="props.tasks.length === 0"
                    type="button"
                    class="mt-8"
                    @click="openComposer"
                >
                    + Add task
                </PrimaryButton>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
