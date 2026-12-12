<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { Monitor } from '@/monitor';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{ monitors: Monitor[] }>();

const form = useForm({
    name: '',
    url: '',
    frequency_minutes: 5,
    is_active: true,
});

const submit = () => {
    form.post('/monitors', { onSuccess: () => form.reset() });
};

const deleteMonitor = (id: number) => {
    if (confirm('Are you sure you want to delete this monitor ?')) {
        router.delete(`/monitors/${id}`);
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-6"
    >
        <div
            class="w-full max-w-2xl rounded-xl border border-sidebar-border bg-white p-6 dark:bg-zinc-900"
        >
            <h2 class="mb-4 text-xl font-bold">Add new monitor</h2>
            <form @submit.prevent="submit" class="flex flex-col gap-4">
                <div>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Name (e.g. Google)"
                        class="w-full rounded-lg border border-gray-600 p-4"
                    />
                    <p
                        v-if="form.errors.name"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <input
                        v-model="form.url"
                        type="text"
                        placeholder="URL (https://...)"
                        class="w-full rounded-lg border border-gray-600 p-4"
                    />
                    <p v-if="form.errors.url" class="mt-1 text-sm text-red-500">
                        {{ form.errors.url }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <label class="text-sm text-gray-500"
                            >Check every (minutes)</label
                        >
                        <input
                            v-model="form.frequency_minutes"
                            type="number"
                            placeholder="minutes.."
                            class="w-full rounded-lg border border-gray-600 p-4"
                        />
                        <p
                            v-if="form.errors.frequency_minutes"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.frequency_minutes }}
                        </p>
                    </div>
                    <div class="mt-6 flex items-center gap-4">
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-5 w-5"
                        />
                        <label class="text-sm font-medium">Active</label>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="cursor-pointer rounded-sm bg-blue-700 p-3 font-bold text-white hover:bg-blue-400 disabled:opacity-50"
                >
                    Add Monitor
                </button>
            </form>
        </div>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="monitor in props.monitors"
                :key="monitor.id"
                class="flex flex-col justify-between rounded-xl border border-sidebar-border bg-white p-6 dark:bg-zinc-900"
            >
                <div>
                    <div class="flex items-start justify-between">
                        <h3 class="text-lg font-bold">{{ monitor.name }}</h3>
                        <span
                            class="rounded-full px-2 py-1 text-xs font-bold"
                            :class="
                                monitor.is_active
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-gray-100 text-gray-700'
                            "
                        >
                            {{ monitor.is_active ? 'ACTIVE' : 'PAUSED' }}
                        </span>
                    </div>
                    <a
                        :href="monitor.url"
                        target="_blank"
                        class="text-sm text-blue-500 hover:underline"
                        >{{ monitor.url }}</a
                    >
                </div>

                <div
                    class="mt-6 flex items-center justify-between border-t border-sidebar-border pt-4"
                >
                    <Link
                        :href="`/monitors/${monitor.id}`"
                        class="font-semibold text-blue-600 hover:underline"
                        >View Chart</Link
                    >

                    <button
                        @click="deleteMonitor(monitor.id)"
                        class="text-md cursor-pointer font-semibold text-red-600 hover:text-red-800"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>

        <div
            class="p-12 text-center text-gray-500"
            v-if="props.monitors.length === 0"
        >
            <p>No monitors yet. Add your first website above!</p>
        </div>
    </div>
</template>
