<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineOptions({
    layout: AdminLayout,
});

defineProps({
    slug: String,
    title: String,
    record: Object,
});

function destroy(slug, id) {
    if (!window.confirm('Delete this row permanently?')) {
        return;
    }

    router.delete(route('admin.resources.destroy', [slug, id]));
}
</script>

<template>
    <Head :title="`${title} detail`" />

    <div class="space-y-6">
        <div class="flex flex-col gap-3 border-b border-primary-50 pb-4">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-700">{{ title }}</p>
            <div class="flex flex-wrap gap-3">
                <Link :href="route('admin.resources.index', slug)" class="rounded-2xl border border-primary-100 px-4 py-2 text-sm font-semibold text-primary-800">
                    ← Back
                </Link>
                <Link :href="route('admin.resources.edit', [slug, record.id])" class="rounded-2xl bg-primary px-4 py-2 text-sm font-bold text-white shadow-md shadow-primary-900/20">
                    ✎ Edit row
                </Link>
                <button type="button" class="rounded-2xl bg-secondary px-4 py-2 text-sm font-bold text-white shadow-md shadow-secondary/30" @click="destroy(slug, record.id)">
                    🗑️ Delete row
                </button>
            </div>
            <h1 class="text-2xl font-semibold text-primary-950">Record #{{ record.id }}</h1>
        </div>

        <dl class="grid gap-5 rounded-3xl border border-primary-100 bg-white p-8 shadow-xl shadow-primary-900/10 md:grid-cols-2">
            <div v-for="(value, field) in record" :key="field">
                <dt class="text-xs font-bold uppercase tracking-[0.28em] text-primary-900/60">{{ field.replace('_', ' ') }}</dt>
                <dd class="mt-1 break-words text-sm font-semibold text-primary-950">{{ typeof value === 'object' ? JSON.stringify(value, null, 2) : value }}</dd>
            </div>
        </dl>
    </div>
</template>
