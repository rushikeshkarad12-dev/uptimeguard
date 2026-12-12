<script setup lang="ts">
import type { Monitor } from '@/monitor';
import { router, Link, usePoll, Head } from '@inertiajs/vue3';

const props = defineProps<{monitor: Monitor}>();

usePoll(10000);

const toggleActive = () =>{
    router.put(`/monitors/${props.monitor.id}`,{
        is_active : !props.monitor.is_active
    },{
        preserveScroll:true
    });
};

const formatDate = (dateStr : string|null) =>{
    if(!dateStr) return '-';
    return new Date(dateStr).toLocaleString();
}
</script>

<template>
    <Head :title="`${monitor.name}-Monitor`"/>

    <div class="p-8 max-w-5xl mx-auto flex flex-col gap-6">
        <Link href="/dashboard" class="text-blue-600 hover:underline mb-4 inline-block">Back to Dashboard</Link>

        <div class="flex justify-between items-start">
            <div>
                <div class="flex items-center gap-4">
                    <h1 class="font-bold text-3xl">{{ monitor.name }}</h1>
                    <span class="px-2 py-1 text-xs font-bold rounded-full" :class="monitor.is_active ? 'bg-green-100 text-green-700':'bg-gray-100 text-gray-700'">
                        {{ monitor.is_active ? 'ACTIVE':'PAUSED'}}
                    </span>
                </div>
                <a :href="monitor.url" target="_blank" class="text-sm text-blue-500 hover:underline">{{ monitor.url }}</a>
            </div>

            <button 
                @click="toggleActive"
                class="px-4 py-2 rounded-lg font-semibold border"
                :class="monitor.is_active ? 'border-yellow-500 text-yellow-600 hover:bg-yellow-50' : 'border-green-500 text-green-600 hover:bg-green-50'"
            >
                {{ monitor.is_active ? 'Pause':'Resume' }}
            </button>
        </div>

        <div class="mt-6 flex gap-8 text-sm text-gray-600 border-t pt-4">
                <p><strong>Interval:</strong> Every {{ monitor.frequency_minutes }} min</p>
                <p><strong>Last Checked:</strong> {{ monitor.last_checked_at ? formatDate(monitor.last_checked_at) : 'Pending' }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border shadow-sm">
        <h2 class="text-xl font-bold mb-4">Incidents</h2>
        <p v-if="!monitor.incidents?.length" class="text-gray-500 italic">
            No incidents recorded. Smooth sailing!
        </p>

        <table v-else class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b text-sm text-gray-500">
                    <th class="py-2">Status</th>
                    <th class="py-2">Reason</th>
                    <th class="py-2">Started At</th>
                    <th class="py-2">Resolved At</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="incident in monitor.incidents" :key="incident.id" class="border-b last:border-0">
                <td class="py-3">
                    <span v-if="incident.resolved_at === null" class="px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-700">ONGOING</span>
                    <span v-else class="px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-700">RESOLVED</span>
                </td>
                <td class="py-3 text-sm">{{ incident.reason }}</td>
                <td class="py-3 text-sm text-gray-500">{{ formatDate(incident.started_at) }}</td>
                <td class="py-3 text-sm text-gray-500">{{ incident.resolved_at ? formatDate(incident.resolved_at) : '—' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-white p-6 rounded-xl border shadow-sm">
        <h2 class="text-xl font-bold mb-4">Recent Ping Checks</h2>
            
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b text-sm text-gray-500">
                    <th class="py-2">Result</th>
                    <th class="py-2">HTTP Status</th>
                    <th class="py-2">Response Time</th>
                    <th class="py-2">Checked At</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="check in monitor.ping_checks" :key="check.id" class="border-b last:border-0">
                    <td class="py-3">
                        <span v-if="check.is_up" class="px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-700">UP</span>
                        <span v-else class="px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-700">DOWN</span>
                    </td>
                    <td class="py-3 text-sm">{{ check.status_code ?? 'Timeout' }}</td>
                    <td class="py-3 text-sm">{{ check.response_time_ms ? `${check.response_time_ms} ms` : '—' }}</td>
                    <td class="py-3 text-sm text-gray-500">{{ formatDate(check.created_at) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

