<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    slug: String,
    title: String,
    columns: Array,
    rows: Object,
    filters: Object,
});

const search = ref(props.filters?.search ?? '');

function applySearch() {
    router.get(
        route('admin.resources.index', props.slug),
        { search: search.value },
        { preserveScroll: true, preserveState: true },
    );
}
</script>

<template>
    <Head :title="`${title}`" />

    <div class="space-y-8">
        <div class="flex flex-col gap-3 border-b border-primary-50 pb-4">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-700">Resource explorer</p>
            <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold capitalize text-primary-950">{{ title }}</h1>
                    <p class="mt-2 text-sm text-slate-600">Paginated Laravel models with icon actions — add new entries to <span class="font-semibold text-primary-800">config/admin.php</span>.</p>
                </div>

                <form class="flex w-full gap-3 lg:w-auto" @submit.prevent="applySearch">
                    <label class="block flex-1 text-xs font-semibold text-slate-600">
                        Search
                        <input
                            v-model="search"
                            type="text"
                            class="mt-1 w-full rounded-2xl border border-primary-100 px-3 py-2 text-sm shadow-inner placeholder:text-slate-400 lg:w-72"
                            placeholder="Filter..."
                        />
                    </label>
                    <button type="submit" class="mt-6 rounded-2xl bg-secondary px-4 py-2 text-sm font-bold text-white lg:mt-auto">⌕ Scan</button>
                </form>
            </div>
        </div>

        <div class="overflow-auto rounded-3xl border border-primary-100 bg-white shadow-inner shadow-primary-900/5">
            <table class="min-w-full divide-y divide-primary-50 text-sm">
                <thead class="bg-gradient-to-r from-primary-950 to-primary-800 text-[11px] font-bold uppercase tracking-[0.22em] text-blue-50">
                    <tr>
                        <th v-for="column in columns" :key="column" class="px-4 py-3 text-left">
                            {{ column.replace('_', ' ') }}
                        </th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-50">
                    <tr v-for="row in rows.data" :key="row.id" class="hover:bg-primary-50/70">
                        <td v-for="column in columns" :key="column + row.id" class="px-4 py-3 font-medium text-primary-950">
                            <span class="truncate">{{ row[column] ?? '…' }}</span>
                        </td>
                        <td class="flex flex-wrap justify-end gap-2 px-4 py-3 text-right font-bold">
                            <Link
                                :href="route('admin.resources.show', [slug, row.id])"
                                class="rounded-xl border border-primary-100 px-3 py-2 text-[11px] text-primary-800"
                            >
                                👁 Detail
                            </Link>
                            <Link
                                :href="route('admin.resources.edit', [slug, row.id])"
                                class="rounded-xl bg-primary px-3 py-2 text-[11px] text-white"
                            >
                                ✎ Edit
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="rows.links?.length > 3" class="flex flex-wrap items-center justify-between gap-3 text-xs font-semibold text-primary-900">
            <Link
                v-for="link in rows.links"
                :key="link.label + link.url"
                :href="link.url || '#'"
                class="rounded-full px-4 py-2"
                :class="link.active ? 'bg-secondary text-white' : 'border border-primary-100 bg-white text-primary-800'"
                preserve-scroll
            >
                <span v-html="link.label"></span>
            </Link>
        </div>
    </div>
</template>
