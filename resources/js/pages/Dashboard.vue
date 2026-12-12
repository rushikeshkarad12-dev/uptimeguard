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

const props = defineProps<{ monitors: Monitor[]}>();

const form = useForm({
    name:'',
    url:'',
    frequency_minutes:5,
    is_active:true
});

const submit = () =>{
    form.post("/monitors",{onSuccess: ()=> form.reset()})
};

const deleteMonitor = (id:number) =>{
    if(confirm('Are you sure you want to delete this monitor ?')){
        router.delete(`/monitors/${id}`);
    }
}
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-6"
    >
        <div class="w-full max-w-2xl bg-white dark:bg-zinc-900 p-6 rounded-xl border border-sidebar-border">

            <h2 class="text-xl font-bold mb-4">Add new monitor</h2>
                <form @submit.prevent="submit" class="flex flex-col gap-4">

                    <div>
                        <input v-model="form.name" type="text" placeholder="Name (e.g. Google)" class="w-full border border-gray-600 p-4 rounded-lg"/>
                        <p v-if="form.errors.name" class="text-sm text-red-500 mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <input v-model="form.url" type="text" placeholder="URL (https://...)" class="w-full border border-gray-600 p-4 rounded-lg"/>
                        <p v-if="form.errors.url" class="text-sm text-red-500 mt-1">{{ form.errors.url }}</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <label class="text-sm text-gray-500">Check every (minutes)</label>
                            <input v-model="form.frequency_minutes" type="number" placeholder="minutes.." class="w-full border border-gray-600 p-4 rounded-lg"/>
                            <p v-if="form.errors.frequency_minutes" class="text-sm text-red-500 mt-1">{{ form.errors.frequency_minutes }}</p>
                        </div>
                        <div class="flex items-center gap-4 mt-6">
                            <input v-model="form.is_active" type="checkbox" class="w-5 h-5"/>
                            <label class="text-sm font-medium">Active</label>
                        </div>
                    </div>

                        <button type="submit" :disabled="form.processing" class="p-3 bg-blue-700 text-white font-bold rounded-sm cursor-pointer hover:bg-blue-400 disabled:opacity-50">
                            Add Monitor
                        </button>
                </form>
            </div>

            <div
                class="grid gap-4 md:grid-cols-2 lg:grid-cols-3"
            >

                <div v-for="monitor in props.monitors"
                 :key="monitor.id"
                 class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-sidebar-border flex flex-col justify-between"
                >

                   <div>
                        <div class="flex justify-between items-start">
                            <h3 class="text-lg font-bold">{{ monitor.name }}</h3>
                            <span class="px-2 py-1 text-xs font-bold rounded-full" :class="monitor.is_active ? 'bg-green-100 text-green-700':'bg-gray-100 text-gray-700'">
                                {{ monitor.is_active ? 'ACTIVE':'PAUSED'}}
                            </span>
                        </div>
                        <a :href="monitor.url" target="_blank" class="text-sm text-blue-500 hover:underline">{{ monitor.url }}</a>
                    </div>

                    <div class="mt-6 pt-4 border-t border-sidebar-border flex justify-between items-center">
                        <Link :href="`/monitors/${monitor.id}`" class="text-blue-600 font-semibold hover:underline">View Chart</Link>

                        <button @click="deleteMonitor(monitor.id)" class="text-red-600 text-md hover:text-red-800 font-semibold cursor-pointer">Delete</button>
                    </div> 

                </div>

            </div>

            <div
                class="text-center p-12 text-gray-500" v-if="props.monitors.length === 0"
            >
                <p>No monitors yet. Add your first website above!</p>
            </div>

        </div>
</template>

