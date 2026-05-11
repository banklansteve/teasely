<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    slug: String,
    title: String,
    editable: Array,
    recordId: [String, Number],
    form: Object,
});

const form = useForm({ ...props.form });

function submit() {
    form.patch(route('admin.resources.update', [props.slug, props.recordId]));
}
</script>

<template>
    <Head :title="`${title} · edit`" />

    <div class="space-y-6">
        <div class="flex flex-wrap gap-3">
            <Link :href="route('admin.resources.show', [slug, recordId])" class="rounded-2xl border border-primary-100 px-4 py-2 text-sm font-semibold text-primary-900">
                ← Cancel
            </Link>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-700">Editing</p>
                <h1 class="mt-2 text-2xl font-bold text-primary-950">{{ title }}</h1>
                <p class="text-xs text-primary-900/70">Only allow-listed fields mutate here — extend <span class="font-semibold text-primary-800">editable</span> per resource.</p>
            </div>
        </div>

        <form class="space-y-6 rounded-3xl border border-primary-100 bg-white p-8 shadow-xl shadow-primary-900/10" @submit.prevent="submit">
            <div v-for="field in editable" :key="field" class="space-y-2">
                <label class="text-[11px] font-bold uppercase tracking-[0.24em] text-primary-950/70">{{ field.replace('_', ' ') }}</label>
                <textarea
                    v-if="field === 'body' || field === 'bio' || field === 'details'"
                    v-model="form[field]"
                    rows="4"
                    class="w-full rounded-2xl border border-primary-100 bg-slate-50 px-3 py-3 text-sm text-primary-950 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/50"
                ></textarea>
                <label v-else-if="field === 'is_active'" class="inline-flex items-center gap-3 rounded-2xl border border-primary-100 bg-white px-3 py-2 text-sm font-semibold">
                    <input v-model="form[field]" type="checkbox" class="h-5 w-5 rounded border-primary-300 text-secondary focus:ring-secondary" />
                    Active
                </label>
                <input
                    v-else
                    v-model="form[field]"
                    type="text"
                    class="w-full rounded-2xl border border-primary-100 bg-slate-50 px-3 py-3 text-sm text-primary-950 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/50"
                />
                <p v-if="form.errors[field]" class="text-xs font-semibold text-secondary-700">{{ form.errors[field] }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-secondary px-6 py-3 text-sm font-bold text-white shadow-lg shadow-secondary/30" :disabled="form.processing">
                    ⚡️ Save updates
                </button>
                <Link :href="route('admin.resources.show', [slug, recordId])" class="rounded-2xl border border-primary-200 px-6 py-3 text-sm font-semibold text-primary-900">
                    Discard
                </Link>
            </div>
        </form>
    </div>
</template>
