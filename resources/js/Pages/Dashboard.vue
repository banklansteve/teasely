<template>
    <div class="relative min-h-[calc(100vh-4rem)] pb-16 pt-4 sm:pt-6">
        <Head title="Dashboard" />

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_70%_50%_at_50%_-10%,rgba(37,99,235,0.12),transparent),radial-gradient(ellipse_50%_40%_at_100%_0%,rgba(236,72,153,0.1),transparent)]"
        />

        <div class="relative w-full space-y-8">
            <section
                class="overflow-hidden rounded-3xl border border-primary-100 bg-white p-7 shadow-xl shadow-primary-900/5 sm:p-9"
            >
                <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-start gap-4 sm:gap-6">
                        <div
                            class="flex h-[4.75rem] w-[4.75rem] shrink-0 items-center justify-center rounded-[1.65rem] border border-primary-100 bg-primary-50 text-2xl font-bold text-primary-800"
                        >
                            <img v-if="profile.avatar_url" :src="profile.avatar_url" alt="" class="h-full w-full rounded-[1.55rem] object-cover" />
                            <span v-else>{{ profile.initials }}</span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary-600">Your space</p>
                            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                Hi, {{ profile.full_name?.split(' ')[0] || 'there' }}
                            </h1>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                                A bright hub for today&apos;s curated deck, your chats, and gentle nudges to deepen your personality profile.
                            </p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span
                                    v-if="profile.intention"
                                    class="inline-flex items-center gap-2 rounded-full border border-primary-100 bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-900"
                                >
                                    <HiSparkles class="h-4 w-4 text-secondary-500" />
                                    {{ profile.intention }}
                                </span>
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ stats.profile_completion }}% profile depth
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-row sm:flex-wrap sm:justify-end sm:gap-3">
                        <Link
                            :href="route('discover.index')"
                            class="group inline-flex flex-1 flex-col gap-3 rounded-2xl border border-primary-100 bg-primary-50/60 p-4 text-left shadow-sm transition hover:border-primary-200 hover:bg-primary-50 sm:flex-initial sm:w-44"
                        >
                            <HiBolt class="h-7 w-7 text-primary-600 transition group-hover:scale-[1.04]" />
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-primary-700">Discover</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">Daily deck</p>
                            </div>
                        </Link>
                        <Link
                            :href="route('matches.index')"
                            class="group inline-flex flex-1 flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-secondary-200 hover:shadow-md sm:flex-initial sm:w-44"
                        >
                            <HiHeart class="h-7 w-7 text-secondary-500 transition group-hover:scale-[1.04]" />
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Matches</p>
                                <p class="mt-1 text-2xl font-bold text-slate-900">{{ stats.matches }}</p>
                            </div>
                        </Link>
                        <Link
                            :href="route('messages.index')"
                            class="group inline-flex flex-1 flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-primary-200 hover:shadow-md sm:flex-initial sm:w-44"
                        >
                            <HiChatBubbleLeftRight class="h-7 w-7 text-primary-600 transition group-hover:scale-[1.04]" />
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Chats</p>
                                <p class="mt-1 text-2xl font-bold text-slate-900">{{ stats.conversations }}</p>
                                <p v-if="stats.unread_messages > 0" class="mt-1 text-xs font-medium text-secondary-600">
                                    {{ stats.unread_messages }} unread thread{{ stats.unread_messages === 1 ? '' : 's' }}
                                </p>
                            </div>
                        </Link>
                        <Link
                            :href="route('profile.edit')"
                            class="group inline-flex flex-1 flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-primary-200 sm:flex-initial sm:w-44"
                        >
                            <HiUserCircle class="h-7 w-7 text-slate-600 transition group-hover:scale-[1.04]" />
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Profile</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">Edit polish</p>
                                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div
                                        class="h-full rounded-full bg-gradient-to-r from-secondary-400 to-primary-500 transition-[width]"
                                        :style="{ width: stats.profile_completion + '%' }"
                                    ></div>
                                </div>
                            </div>
                        </Link>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-12">
                <div class="space-y-5 lg:col-span-7">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40 sm:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-lg font-bold text-slate-900">Profile snapshot</h2>
                            <Link
                                v-if="profile.slug"
                                :href="route('profile.public', profile.slug)"
                                class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-100"
                            >
                                Public view
                            </Link>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{
                                profile.bio ||
                                'Add a short teaser in onboarding — personality-first answers already boost your chemistry score.'
                            }}
                        </p>
                        <dl class="mt-5 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Interests</dt>
                                <dd class="mt-1 text-lg font-semibold text-slate-900">{{ profile.interests_count }}</dd>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Media</dt>
                                <dd class="mt-1 text-lg font-semibold text-slate-900">{{ profile.media_count }}</dd>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Member since</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-800">{{ profile.joined_at_human }}</dd>
                            </div>
                        </dl>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <Link
                                :href="route('discover.index')"
                                class="inline-flex flex-1 min-w-[8rem] items-center justify-center gap-2 rounded-2xl bg-primary-600 px-4 py-3 text-center text-sm font-bold text-white shadow-lg shadow-primary-600/25 transition hover:bg-primary-700 sm:flex-none sm:min-w-0 sm:px-5"
                            >
                                <HiSparkles class="h-5 w-5" />
                                Today&apos;s deck
                            </Link>
                            <Link
                                :href="route('messages.index')"
                                class="inline-flex flex-1 min-w-[8rem] items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-center text-sm font-bold text-slate-800 transition hover:bg-slate-50 sm:flex-none sm:min-w-0 sm:px-5"
                            >
                                Open messages
                            </Link>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-2">
                                <HiBolt class="h-6 w-6 text-secondary-500" />
                                <h2 class="text-lg font-bold text-slate-900">Today&apos;s picks</h2>
                            </div>
                            <Link :href="route('discover.index')" class="text-xs font-semibold text-primary-700 hover:text-primary-900"> Open hub → </Link>
                        </div>
                        <ul class="mt-5 space-y-3">
                            <li v-if="suggested_matches.length === 0" class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">
                                Your deck is still assembling — check Discover after your personality onboarding is complete.
                            </li>
                            <li
                                v-for="m in suggested_matches"
                                :key="m.id"
                                class="flex items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 transition hover:border-primary-200"
                            >
                                <Link :href="route('profile.public', m.slug)" class="flex min-w-0 flex-1 items-center gap-3">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-primary-100 bg-primary-50 text-xs font-bold text-primary-800"
                                    >
                                        <img v-if="m.avatar_url" :src="m.avatar_url" alt="" class="h-full w-full object-cover" />
                                        <span v-else>{{ m.initials }}</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-semibold text-slate-900">{{ m.full_name }}</p>
                                        <p class="text-xs text-slate-500">{{ m.score }}% chemistry</p>
                                    </div>
                                </Link>
                                <Link
                                    v-if="m.match_id && !m.discovery_unlocked"
                                    :href="route('discover.show', m.match_id)"
                                    class="rounded-xl bg-secondary px-3 py-2 text-xs font-bold text-white shadow-sm"
                                >
                                    Warm up
                                </Link>
                                <button
                                    v-else-if="m.discovery_unlocked"
                                    type="button"
                                    class="rounded-xl bg-primary-600 px-3 py-2 text-xs font-bold text-white shadow-sm"
                                    @click="startDm(m.id)"
                                    :disabled="dmStarting === m.id"
                                >
                                    <span class="flex items-center gap-1">
                                        <HiArrowPath v-if="dmStarting === m.id" class="h-3.5 w-3.5 animate-spin" />
                                        Chat
                                    </span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="space-y-5 lg:col-span-5">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-7">
                        <div class="flex items-center gap-2">
                            <HiChatBubbleLeftEllipsis class="h-6 w-6 text-primary-600" />
                            <h2 class="text-lg font-bold text-slate-900">Recent chats</h2>
                        </div>
                        <ul class="mt-4 divide-y divide-slate-100">
                            <li v-if="recent_chats.length === 0" class="py-10 text-center text-sm text-slate-500">No chats yet — warm up a daily pick first.</li>
                            <li v-for="c in recent_chats" :key="c.id" class="flex items-center gap-3 py-3 first:pt-0">
                                <Link :href="route('messages.show', c.id)" class="flex min-w-0 flex-1 items-start gap-3">
                                    <div
                                        class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 text-[11px] font-bold uppercase text-primary-800"
                                    >
                                        <img
                                            v-if="c.other_user?.avatar_url"
                                            :src="c.other_user.avatar_url"
                                            alt=""
                                            class="h-full w-full rounded-2xl object-cover"
                                        />
                                        <span v-else>{{ c.other_user?.initials }}</span>
                                        <span
                                            v-if="c.unread"
                                            class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-secondary-500 shadow shadow-secondary-500/40"
                                            aria-hidden="true"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ c.other_user?.full_name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ c.preview || 'Say hello first — sparks start somewhere.' }}</p>
                                    </div>
                                    <span class="hidden shrink-0 text-[11px] text-slate-400 sm:inline">{{ shortTime(c.last_message_at) }}</span>
                                </Link>
                            </li>
                        </ul>
                        <Link
                            :href="route('messages.index')"
                            class="mt-4 inline-flex w-full justify-center rounded-2xl border border-slate-200 px-4 py-3 text-xs font-bold text-slate-700 transition hover:bg-slate-50"
                        >
                            Go to inbox
                        </Link>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-gradient-to-b from-white to-slate-50 p-6 shadow-inner sm:p-7">
                        <div class="flex items-center gap-2">
                            <HiBell class="h-6 w-6 text-amber-500" />
                            <h2 class="text-lg font-bold text-slate-900">Notifications</h2>
                        </div>
                        <ul class="mt-4 space-y-2">
                            <li v-if="notifications.length === 0" class="rounded-2xl border border-dashed border-slate-200 bg-white px-3 py-6 text-center text-sm text-slate-500">
                                All quiet — we&apos;ll nudge you when something exciting lands.
                            </li>
                            <li
                                v-for="n in notifications"
                                :key="n.id"
                                class="flex flex-col gap-1 rounded-2xl border px-4 py-3 text-sm transition"
                                :class="n.read_at ? 'border-slate-100 bg-white text-slate-500' : 'border-primary-100 bg-primary-50/80 text-slate-900'"
                            >
                                <Link v-if="n.conversation_id" :href="route('messages.show', n.conversation_id)" class="text-left font-semibold hover:text-primary-700">
                                    {{ n.label }}
                                </Link>
                                <p v-else class="font-semibold">{{ n.label }}</p>
                                <p v-if="n.preview" class="text-xs text-slate-600">{{ n.preview }}</p>
                                <span class="text-[11px] text-slate-400">{{ shortTime(n.created_at) }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    HiArrowPath,
    HiBell,
    HiBolt,
    HiChatBubbleLeftEllipsis,
    HiChatBubbleLeftRight,
    HiHeart,
    HiSparkles,
    HiUserCircle,
} from '@kalimahapps/vue-icons/hi';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: AppLayout });

defineProps({
    profile: { type: Object, required: true },
    stats: { type: Object, required: true },
    recent_chats: { type: Array, default: () => [] },
    notifications: { type: Array, default: () => [] },
    suggested_matches: { type: Array, default: () => [] },
});

const dmStarting = ref(null);

function shortTime(iso) {
    if (!iso) {
        return '';
    }
    try {
        return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(iso));
    } catch {
        return '';
    }
}

function startDm(userId) {
    if (dmStarting.value) {
        return;
    }
    dmStarting.value = userId;

    router.post(
        route('conversations.store'),
        { user_id: userId },
        {
            preserveScroll: true,
            showProgress: false,
            onFinish: () => {
                dmStarting.value = null;
            },
        },
    );
}
</script>
