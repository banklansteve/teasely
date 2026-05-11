<template>
    <div class="min-h-[calc(100vh-4.5rem)] bg-gradient-to-b from-slate-50 via-white to-slate-50 px-3 py-10 sm:px-6 sm:py-16">
        <Head :title="profile.display_name" />

        <div class="mx-auto flex max-w-lg flex-col items-center text-center">
            <div class="relative mb-6 w-full">
                <div class="absolute inset-x-8 -top-6 h-28 rounded-full bg-primary-200/40 blur-3xl" aria-hidden="true" />
                <div
                    class="relative mx-auto flex h-36 w-36 items-center justify-center overflow-hidden rounded-[2rem] border-4 border-white bg-gradient-to-br from-primary-100 to-white shadow-2xl shadow-primary-900/10"
                >
                    <img v-if="profile.avatar_url" :src="profile.avatar_url" :alt="profile.display_name" class="h-full w-full object-cover" />
                    <span v-else class="text-4xl font-bold text-primary-800">{{ profile.initials || 'M' }}</span>
                </div>
            </div>

            <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-primary-600">
                <template v-if="profile.member_since_year"> Member · since {{ profile.member_since_year }} </template>
                <template v-else> Teasely member </template>
            </p>

            <p
                v-if="profile.presence"
                class="mt-2 inline-flex rounded-full bg-primary-50 px-4 py-2 text-[11px] font-bold text-primary-800 ring-1 ring-primary-200"
            >
                {{ profile.presence.is_online ? 'Online now' : `Last seen ${profile.presence.last_active_human || 'recently'}` }}
            </p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-[2.1rem]">
                {{ profile.display_name }}
            </h1>

            <p v-if="profile.city" class="mt-2 text-sm font-medium text-slate-500">{{ profile.city }}</p>
            <p v-if="profile.approx_age" class="mt-1 text-xs text-slate-400">Age {{ profile.approx_age }}</p>

            <p v-if="profile.intention" class="mt-5 max-w-md text-sm font-semibold leading-relaxed text-primary-800">
                "{{ profile.intention }}"
            </p>

            <div v-if="profile.interest_labels?.length" class="mt-6 flex flex-wrap justify-center gap-2">
                <span
                    v-for="tag in profile.interest_labels"
                    :key="tag"
                    class="rounded-full border border-primary-100 bg-primary-50/80 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-primary-800"
                >
                    {{ tag }}
                </span>
            </div>

            <div v-if="profile.photos?.length" class="mt-10 grid w-full max-w-md grid-cols-3 gap-2">
                <div v-for="(url, idx) in profile.photos" :key="idx" class="aspect-square overflow-hidden rounded-2xl border border-slate-100 bg-slate-50">
                    <img :src="url" alt="" class="h-full w-full object-cover" loading="lazy" />
                </div>
            </div>

            <article
                v-if="profile.bio_excerpt"
                class="mt-10 w-full max-w-md rounded-[1.75rem] border border-slate-200/80 bg-white/90 p-6 text-left shadow-xl shadow-slate-200/40 backdrop-blur-sm"
            >
                <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Bio</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700">
                    {{ profile.bio_excerpt }}
                </p>
            </article>

            <div class="mt-10 flex w-full max-w-sm flex-col gap-3">
                <template v-if="can_manage">
                    <Link
                        :href="route('profile.edit')"
                        class="w-full rounded-2xl bg-gradient-to-r from-primary-600 to-primary-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-primary-600/30"
                    >
                        Manage my profile
                    </Link>
                    <Link :href="route('messages.index')" class="w-full rounded-2xl border border-slate-200 bg-white py-3 text-sm font-bold text-slate-800">
                        Open messages
                    </Link>
                </template>

                <template v-else-if="can_send_message">
                    <button
                        type="button"
                        class="w-full rounded-2xl bg-secondary px-4 py-3 text-sm font-bold text-white shadow-lg shadow-secondary/30"
                        @click="startConversation"
                    >
                        Send a message
                    </button>
                    <Link :href="route('messages.index')" class="w-full rounded-2xl border border-slate-200 py-3 text-sm font-bold text-slate-800">
                        Back to inbox
                    </Link>
                </template>

                <template v-else>
                    <p class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        We keep public cards light on purpose. Matching unlocks richer context and chat.
                    </p>
                    <Link :href="route('matches.index')" class="w-full rounded-2xl bg-primary-600 py-3 text-sm font-bold text-white shadow-md shadow-primary-600/25">
                        Explore matches
                    </Link>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    profile: { type: Object, required: true },
    can_manage: { type: Boolean, default: false },
    can_send_message: { type: Boolean, default: false },
});

function startConversation() {
    router.post(
        route('conversations.store'),
        { user_id: props.profile.recipient_id },
        { preserveScroll: true, showProgress: false },
    );
}
</script>
