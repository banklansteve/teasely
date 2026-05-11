<template>
    <div class="pb-16 pt-4 sm:pt-8">
        <Head title="Discover" />

        <header class="mb-8 text-center sm:text-left">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-primary-600">Today&apos;s curated deck</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Meaningful intros, not endless scrolling</h1>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-slate-600 sm:mx-0 sm:text-base">
                You receive between {{ deckMeta.min }} and {{ deckMeta.max }} high-signal matches per day. Warm up with a shared prompt,
                vibe cards, and a tiny compatibility game before chat unlocks.
            </p>
        </header>

        <div v-if="items.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="row in items"
                :key="row.match_id"
                class="flex flex-col overflow-hidden rounded-3xl border border-primary-100/90 bg-white shadow-lg shadow-primary-900/5"
            >
                <div class="relative h-48 bg-gradient-to-br from-primary-50 to-slate-50">
                    <img
                        v-if="row.candidate?.profile_photo_url"
                        :src="row.candidate.profile_photo_url"
                        :alt="row.candidate.full_name"
                        class="h-full w-full object-cover"
                    />
                    <div v-else class="flex h-full items-center justify-center text-4xl font-bold text-primary-700">
                        {{ row.candidate?.initials || '?' }}
                    </div>
                    <span
                        class="absolute right-4 top-4 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-primary-800 shadow-sm ring-1 ring-primary-100"
                    >
                        {{ Math.round(row.compatibility_score || 0) }}% chemistry
                    </span>
                    <span
                        v-if="row.candidate?.presence"
                        class="absolute left-4 top-4 rounded-full bg-secondary-600/10 px-3 py-1 text-[11px] font-bold text-secondary-700 ring-1 ring-secondary-600/20"
                    >
                        {{ row.candidate.presence.is_online ? 'Online' : `Last seen ${row.candidate.presence.last_active_human || ''}` }}
                    </span>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h2 class="text-lg font-bold text-slate-900">{{ row.candidate?.full_name }}</h2>
                    <p class="mt-1 text-xs font-semibold text-slate-500">@{{ row.candidate?.username }} · {{ row.candidate?.age ?? '—' }}</p>
                    <p v-if="row.candidate?.intention" class="mt-3 line-clamp-2 text-sm text-primary-800">{{ row.candidate.intention }}</p>
                    <div class="mt-auto flex flex-wrap gap-2 pt-5">
                        <Link
                            :href="route('discover.show', row.match_id)"
                            class="inline-flex flex-1 items-center justify-center rounded-2xl bg-primary-600 px-4 py-2.5 text-center text-sm font-bold text-white shadow-md shadow-primary-600/25"
                        >
                            {{ row.discovery_unlocked_at ? 'View thread' : 'Warm up together' }}
                        </Link>
                        <Link
                            v-if="row.candidate?.slug"
                            :href="route('profile.public', { slug: row.candidate.slug })"
                            class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-800"
                        >
                            Profile
                        </Link>
                    </div>
                </div>
            </article>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-primary-200 bg-primary-50/40 px-6 py-14 text-center">
            <p class="text-lg font-semibold text-primary-900">Your next deck is brewing</p>
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
                Check back tomorrow — we cap volume on purpose. Meanwhile, polish your personality answers in onboarding for stronger
                chemistry scores.
            </p>
            <Link :href="route('onboarding.index')" class="mt-6 inline-flex rounded-2xl bg-secondary px-6 py-3 text-sm font-bold text-white">
                Refine personality profile
            </Link>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    items: { type: Array, default: () => [] },
    deckMeta: { type: Object, default: () => ({ min: 5, max: 12 }) },
});
</script>
