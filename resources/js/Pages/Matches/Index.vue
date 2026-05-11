<template>
    <div class="pb-16 pt-4 sm:pt-8">
        <Head title="Matches" />

        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary-600">Curated daily</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Your matches</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                    {{ todayDeck.length ? `Showing ${todayDeck.length} hand-picked intros for today (cap ${deckMeta.max}).` : 'Your deck will populate after onboarding — we prioritise chemistry over volume.' }}
                </p>
            </div>
            <Link
                :href="route('discover.index')"
                class="inline-flex items-center justify-center rounded-2xl bg-primary-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-primary-600/25"
            >
                Open discovery hub
            </Link>
        </header>

        <section v-if="todayDeck.length" class="mb-12">
            <h2 class="mb-4 text-lg font-bold text-slate-900">Today&apos;s deck</h2>
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="row in todayDeck"
                    :key="row.match_id"
                    class="flex flex-col overflow-hidden rounded-3xl border border-primary-100 bg-white shadow-md shadow-primary-900/5"
                >
                    <div class="h-44 bg-gradient-to-br from-primary-50 to-white">
                        <img
                            v-if="row.candidate?.profile_photo_url"
                            :src="row.candidate.profile_photo_url"
                            :alt="row.candidate.full_name"
                            class="h-full w-full object-cover"
                        />
                        <div v-else class="flex h-full items-center justify-center text-3xl font-bold text-primary-700">
                            {{ row.candidate?.initials }}
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="text-lg font-bold text-slate-900">{{ row.candidate?.full_name }}</h3>
                        <p class="text-xs font-semibold text-slate-500">@{{ row.candidate?.username }}</p>
                        <p class="mt-2 text-sm text-primary-900 line-clamp-2">{{ row.candidate?.intention }}</p>
                        <div class="mt-auto flex flex-wrap gap-2 pt-4">
                            <Link
                                :href="route('discover.show', row.match_id)"
                                class="flex-1 rounded-2xl bg-secondary px-4 py-2.5 text-center text-sm font-bold text-white"
                            >
                                {{ row.discovery_unlocked_at ? 'Chat ready' : 'Warm up' }}
                            </Link>
                            <Link
                                v-if="row.candidate?.slug"
                                :href="route('profile.public', { slug: row.candidate.slug })"
                                class="rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-800"
                            >
                                Profile
                            </Link>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section v-if="savedMatches.length" class="mb-12">
            <h2 class="mb-3 text-lg font-bold text-slate-900">Unlocked chemistry</h2>
            <p class="mb-4 text-sm text-slate-600">People you&apos;ve already moved past the warmup with.</p>
            <ul class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white">
                <li v-for="m in savedMatches" :key="m.id" class="flex flex-wrap items-center gap-4 px-4 py-4">
                    <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-2xl bg-primary-50 text-sm font-bold text-primary-800">
                        <img
                            v-if="otherUser(m)?.profile_photo_url"
                            :src="otherUser(m).profile_photo_url"
                            alt=""
                            class="h-full w-full object-cover"
                        />
                        <span v-else>{{ otherUser(m)?.initials }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-900">{{ otherUser(m)?.full_name }}</p>
                        <p class="text-xs text-slate-500">{{ Math.round(m.compatibility_score || 0) }}% chemistry</p>
                    </div>
                    <Link :href="route('discover.show', m.id)" class="text-sm font-bold text-primary-700">Open</Link>
                </li>
            </ul>
        </section>

        <section v-if="browsePreview.length" class="rounded-3xl border border-dashed border-primary-200 bg-primary-50/30 p-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-primary-800">Browse preview (not in today&apos;s cap)</h2>
            <p class="mt-2 text-sm text-slate-600">
                A peek at the wider pool — these won&apos;t unlock messaging until they surface in a future deck.
            </p>
            <ul class="mt-4 flex flex-wrap gap-3">
                <li
                    v-for="c in browsePreview"
                    :key="'peek-' + c.id"
                    class="rounded-2xl border border-white bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm"
                >
                    {{ c.full_name }}
                    <span class="ml-2 text-xs text-primary-600">{{ Math.round(c.compatibility_score || 0) }}%</span>
                </li>
            </ul>
        </section>

        <div v-if="!todayDeck.length && !savedMatches.length" class="rounded-3xl border border-primary-100 bg-white p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">We&apos;re calibrating your first deck</h2>
            <ul class="mt-4 space-y-2 text-sm text-slate-600">
                <li v-for="tip in refinementTips" :key="tip">• {{ tip }}</li>
            </ul>
            <Link :href="route('onboarding.index')" class="mt-6 inline-flex rounded-2xl bg-primary px-5 py-3 text-sm font-bold text-white">
                Personality onboarding
            </Link>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    todayDeck: { type: Array, default: () => [] },
    deckMeta: { type: Object, default: () => ({ min: 5, max: 12 }) },
    savedMatches: { type: Array, default: () => [] },
    refinementTips: { type: Array, default: () => [] },
    browsePreview: { type: Array, default: () => [] },
});

const page = usePage();

function otherUser(matchRow) {
    const me = page.props.auth?.user?.id;
    if (!me) {
        return matchRow.user_one;
    }

    return matchRow.user_one_id === me ? matchRow.user_two : matchRow.user_one;
}
</script>
