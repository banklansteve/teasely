<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import Chart from 'chart.js/auto';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    tiles: Array,
    userStatusDistribution: Object,
    messageChart: Object,
    resourceKeys: Array,
});

const lineCanvas = ref(null);
const doughnutCanvas = ref(null);

onMounted(() => {
    if (!lineCanvas.value || !doughnutCanvas.value) {
        return;
    }

    const lineCtx = lineCanvas.value.getContext('2d');
    const doughnutCtx = doughnutCanvas.value.getContext('2d');

    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: props.messageChart.labels,
            datasets: [
                {
                    label: 'Messages (7d)',
                    data: props.messageChart.data,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.15)',
                    fill: true,
                    tension: 0.35,
                },
            ],
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    ticks: {
                        font: {
                            weight: '600',
                        },
                    },
                },
            },
            responsive: true,
            maintainAspectRatio: false,
        },
    });

    const labels = Object.keys(props.userStatusDistribution || {});
    const values = labels.map((k) => props.userStatusDistribution[k]);

    new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [
                {
                    label: 'Users by status',
                    data: values,
                    backgroundColor: ['#dbeafe', '#fecdd3', '#fef3c7', '#fde68a'],
                    borderWidth: 0,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom' },
            },
        },
    });
});
</script>

<template>
    <Head title="Admin overview" />

    <div class="space-y-8">
        <div class="flex flex-col gap-3">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-700">Operational snapshot</p>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-bold text-primary-950">Teasely control center</h1>
                <p class="text-sm text-slate-600">
                    Quickly monitor growth, moderator workload, and product health · resources auto-register via
                    <code class="rounded bg-white px-1 py-0.5 text-xs text-primary-800">config/admin.php</code>
                </p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article
                v-for="tile in tiles"
                :key="tile.label"
                class="rounded-3xl border border-primary-100 bg-white px-6 py-5 shadow-sm shadow-primary-900/5"
            >
                <p class="text-xs uppercase tracking-[0.16em] text-slate-500">{{ tile.label }}</p>
                <p class="mt-3 text-4xl font-bold text-primary-900">{{ tile.value }}</p>
                <p class="mt-2 text-xs font-semibold text-primary-700">{{ tile.hint }}</p>
            </article>
        </div>

        <div class="grid gap-6 xl:grid-cols-5">
            <div class="xl:col-span-3 rounded-3xl border border-primary-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-primary-950">Realtime engagement</h2>
                    <span class="rounded-full bg-primary-50 px-3 py-1 text-[11px] font-bold uppercase text-primary-800">Rolling 7d</span>
                </div>
                <div class="mt-6 h-[320px]">
                    <canvas ref="lineCanvas" class="h-full w-full"></canvas>
                </div>
            </div>
            <div class="rounded-3xl border border-secondary-100 bg-white p-6 shadow-sm xl:col-span-2">
                <h2 class="text-lg font-semibold text-secondary-950">Account health mix</h2>
                <p class="text-xs font-semibold text-secondary-900/70">Understand distribution of onboarding & safety states.</p>
                <div class="mt-8 h-[300px]">
                    <canvas ref="doughnutCanvas" class="h-full w-full"></canvas>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-primary-100 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-2 border-b border-primary-50 pb-4">
                <h2 class="text-lg font-semibold text-primary-950">Shortcuts</h2>
                <p class="text-sm text-slate-600">Registered resources wired through the generic explorer.</p>
            </div>
            <div class="mt-6 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="slug in resourceKeys"
                    :key="slug"
                    :href="route('admin.resources.index', slug)"
                    class="flex items-center justify-between rounded-2xl border border-primary-100 bg-primary-50/40 px-4 py-3 text-sm font-bold text-primary-900 transition hover:-translate-y-0.5 hover:border-primary-200"
                >
                    <span class="capitalize">{{ slug.replace('-', ' ') }}</span>
                    <span class="text-lg">↗</span>
                </Link>
            </div>
        </div>
    </div>
</template>
