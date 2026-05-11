<template>
    <div class="mx-auto w-full max-w-7xl px-3 pb-6 pt-2 sm:px-4 lg:px-6">
        <div class="flex min-h-[calc(100vh-4rem)] flex-col gap-px overflow-hidden rounded-2xl border border-primary-100/80 bg-white text-slate-900 shadow-sm lg:flex-row lg:bg-slate-100">
            <!-- Mobile drawers trigger -->
            <div class="flex items-center justify-between border-b border-primary-100 bg-white px-3 py-3 sm:px-4 lg:hidden">
                <button type="button" class="rounded-xl bg-primary px-4 py-2 text-sm font-bold text-white" @click="drawerOpen = true">
                    Conversations
                </button>
                <div class="truncate text-center text-xs font-semibold text-slate-500">
                    <span class="truncate text-sm font-bold text-primary-900">
                        {{ activeConversation ? conversationTitle(activeConversation.other_user) : 'Select a conversation' }}
                    </span>
                </div>
                <Link :href="route('matches.index')" class="rounded-xl bg-secondary px-3 py-2 text-xs font-bold text-white">
                    Matches
                </Link>
            </div>

            <!-- Sidebar (desktop always visible; mobile drawer) -->
            <Transition
                enter-active-class="transition transform duration-200 ease-out"
                leave-active-class="transition transform duration-150 ease-in"
                enter-from-class="-translate-x-full opacity-70"
                enter-to-class="translate-x-0 opacity-100"
                leave-from-class="translate-x-0 opacity-100"
                leave-to-class="-translate-x-full opacity-70"
            >
                <aside
                    v-if="drawerOpen"
                    class="fixed inset-0 z-40 lg:static lg:z-0 lg:flex lg:flex-shrink-0"
                    aria-modal="true"
                >
                    <button type="button" class="absolute inset-0 bg-slate-900/55 lg:hidden" @click="drawerOpen = false"></button>
                    <div
                        class="relative z-10 flex w-[min(100%,340px)] max-w-[90vw] flex-col rounded-none border-primary-100 bg-white pb-24 shadow-xl lg:relative lg:z-10 lg:flex lg:w-[300px] lg:rounded-none lg:border-r lg:shadow-none"
                    >
                        <div class="sticky top-0 z-10 border-b border-primary-100 bg-white px-4 py-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-700">Messaging</p>
                            <div class="mt-2 flex items-center gap-3">
                                <h1 class="text-xl font-semibold text-slate-900">Your chats</h1>
                                <span class="rounded-full bg-primary-50 px-3 py-1 text-[11px] font-semibold text-primary-700"> Premium </span>
                            </div>

                            <p v-if="requiresMatch" class="mt-3 text-[11px] leading-relaxed text-slate-600">
                                You can chat with matches from your onboarding — switch this off globally with
                                <code class="rounded bg-primary-50 px-1 py-0.5 text-[10px]">MESSAGING_REQUIRES_MATCH=false</code>
                                .
                            </p>
                        </div>

                        <div class="flex-1 space-y-2 overflow-y-auto px-4 py-3">
                            <p class="mt-4 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Matched members</p>
                            <button
                                v-for="candidate in matchUsers"
                                :key="candidate.id"
                                type="button"
                                class="flex w-full items-center gap-3 rounded-2xl border border-primary-100 bg-primary-50/40 px-3 py-2 text-left"
                                @click="startChat(candidate.id)"
                            >
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-100 font-semibold text-primary-900">
                                    <img
                                        v-if="candidate.avatar_url"
                                        :src="candidate.avatar_url"
                                        :alt="candidate.full_name"
                                        class="h-full w-full rounded-full object-cover"
                                    />
                                    <span v-else>{{ candidate.initials }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-bold text-primary-950">{{ candidate.full_name }}</div>
                                    <div class="truncate text-xs text-slate-600">Open chat</div>
                                </div>
                                <span class="rounded-full bg-secondary px-2 py-1 text-[11px] font-bold text-white">New</span>
                            </button>

                            <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Active threads</p>
                            <Link
                                v-for="item in conversations"
                                :key="item.id"
                                :href="route('messages.show', item.id)"
                                class="flex w-full items-center gap-3 rounded-2xl border px-3 py-2 text-left transition"
                                :class="
                                    activeConversation && activeConversation.id === item.id
                                        ? 'border-secondary bg-secondary/10'
                                        : 'border-slate-200 bg-white hover:border-primary-200 hover:bg-primary-50/50'
                                "
                                @click="drawerOpen = false"
                            >
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 font-semibold text-primary-800">
                                    <img
                                        v-if="item.other_user?.avatar_url"
                                        :src="item.other_user.avatar_url"
                                        :alt="item.other_user.full_name"
                                        class="h-full w-full rounded-full object-cover"
                                    />
                                    <span v-else>{{ item.other_user?.initials || '?' }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-bold text-primary-950">
                                        {{ item.other_user ? conversationTitle(item.other_user) : 'Conversation' }}
                                    </div>
                                    <div class="truncate text-[11px] text-slate-600">{{ item.preview || 'Say hello...' }}</div>
                                </div>
                            </Link>
                            <p v-if="!matchUsers.length && !conversations.length" class="text-sm text-slate-500">Nothing here yet — check your matches!</p>
                        </div>

                        <div class="border-t border-primary-100 bg-white p-4 lg:hidden">
                            <button
                                type="button"
                                class="w-full rounded-xl border border-primary-100 py-3 text-sm font-semibold text-primary-900"
                                @click="drawerOpen = false"
                            >
                                Close sidebar
                            </button>
                        </div>
                    </div>
                </aside>
            </Transition>

            <!-- Desktop sidebar -->
            <div class="sticky top-[4rem] hidden h-[calc(100vh-4rem)] w-[280px] flex-shrink-0 border-r border-primary-100 bg-white lg:flex lg:flex-col">
                <div class="border-b border-primary-100 px-4 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary-700">Messaging</p>
                    <h1 class="mt-2 text-xl font-semibold text-slate-900">Chats</h1>
                    <Link
                        :href="route('matches.index')"
                        class="mt-3 inline-flex w-full justify-center rounded-xl bg-primary px-3 py-2 text-xs font-bold text-white"
                    >
                        Browse matches
                    </Link>
                </div>
                <div class="flex-1 space-y-2 overflow-y-auto px-4 py-3">
                    <p class="mt-4 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Start with a match</p>
                    <button
                        v-for="candidate in matchUsers"
                        :key="'desktop-match-' + candidate.id"
                        type="button"
                        class="flex w-full items-center gap-3 rounded-2xl border border-primary-100 px-3 py-2 text-left hover:bg-primary-50/70"
                        @click="startChat(candidate.id)"
                    >
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-100 font-semibold text-primary-900">
                            <span v-if="!candidate.avatar_url">{{ candidate.initials }}</span>
                            <img v-else :src="candidate.avatar_url" class="h-full w-full rounded-full object-cover" />
                        </div>
                        <div class="truncate text-sm font-semibold">{{ candidate.full_name }}</div>
                        <span class="ml-auto text-[11px] font-bold text-secondary">●</span>
                    </button>

                    <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Inbox</p>
                    <Link
                        v-for="item in conversations"
                        :key="'desk-' + item.id"
                        :href="route('messages.show', item.id)"
                        class="flex items-center gap-3 rounded-2xl border px-3 py-2 transition"
                        :class="
                            activeConversation && activeConversation.id === item.id
                                ? 'border-secondary bg-secondary/10 shadow-sm shadow-secondary/20'
                                : 'border-slate-200 hover:border-primary-200 hover:bg-primary-50/40'
                        "
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-50 font-semibold text-primary-800">
                            <img
                                v-if="item.other_user?.avatar_url"
                                :src="item.other_user.avatar_url"
                                class="h-full w-full rounded-full object-cover"
                                alt=""
                            />
                            <span v-else>{{ item.other_user?.initials || '?' }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold">
                                {{ item.other_user ? conversationTitle(item.other_user) : 'Chat' }}
                            </p>
                            <p class="truncate text-[11px] text-slate-600">{{ item.preview || 'Say hello' }}</p>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Conversation -->
            <section class="flex min-h-[calc(100vh-10rem)] flex-1 flex-col bg-white lg:min-h-[calc(100vh-4rem)]">
                <div v-if="!activeConversation" class="flex flex-1 flex-col items-center justify-center gap-3 px-4 text-center text-slate-600 sm:px-6">
                    <p class="text-lg font-semibold text-primary-900">Pick someone to chat with</p>
                    <p class="max-w-md text-sm">
                        Choose a matched member or an existing thread — delivery is instant here; enable Reverb/Pusher locally for realtime fan-out.
                    </p>
                </div>

                <template v-else>
                    <header class="flex flex-shrink-0 flex-wrap items-center gap-4 border-b border-primary-50 bg-white px-3 py-3 sm:px-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 font-bold text-primary-800">
                            <img
                                v-if="activeConversation.other_user?.avatar_url"
                                :src="activeConversation.other_user.avatar_url"
                                class="h-full w-full rounded-2xl object-cover"
                                alt=""
                            />
                            <span v-else>{{ activeConversation.other_user?.initials || 'TC' }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-lg font-bold text-primary-950">
                                {{ conversationTitle(activeConversation.other_user) }}
                            </div>
                            <div class="truncate text-xs font-semibold text-slate-500">@{{ activeConversation.other_user?.username }}</div>
                        </div>

                        <div class="flex w-full shrink-0 items-center justify-end gap-2 sm:w-auto">
                            <Link
                                v-if="activeConversation.other_user?.slug"
                                class="rounded-xl border border-primary-100 px-3 py-2 text-xs font-bold text-primary-800"
                                :href="route('profile.public', { slug: activeConversation.other_user.slug })"
                            >
                                Profile
                            </Link>
                            <button type="button" class="rounded-xl bg-secondary px-3 py-2 text-xs font-bold text-white" @click="openReport">
                                Report
                            </button>
                        </div>
                    </header>

                    <div ref="messageListEl" class="flex-1 space-y-8 overflow-y-auto bg-slate-50 px-3 py-5 sm:px-5 lg:px-6">
                        <div v-for="group in timeline" :key="group.dateKey" class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-primary-200 to-transparent"></div>
                                <div
                                    class="rounded-full bg-white px-4 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-primary-700 shadow-sm"
                                >
                                    {{ dayHeading(group.dateKey) }}
                                </div>
                                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-primary-200 to-transparent"></div>
                            </div>

                            <div class="space-y-3">
                                <div
                                    v-for="message in group.messages"
                                    :key="message.id"
                                    class="flex"
                                    :class="message.sender_id === authUserId ? 'justify-end' : 'justify-start'"
                                >
                                    <div
                                        class="max-w-[min(640px,92vw)] rounded-3xl px-4 py-3 shadow-sm sm:max-w-[min(640px,88%)]"
                                        :class="
                                            message.sender_id === authUserId
                                                ? 'rounded-br-md bg-gradient-to-br from-primary-600 to-primary-500 text-white'
                                                : 'rounded-bl-md border border-primary-100 bg-white text-slate-900'
                                        "
                                    >
                                        <div class="mb-1 flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                                            <span :class="message.sender_id === authUserId ? 'text-blue-100' : 'text-primary-800'">
                                                {{ message.sender?.full_name || 'Member' }}
                                            </span>
                                            <span :class="message.sender_id === authUserId ? 'text-blue-100' : 'text-slate-500'">
                                                {{ timeLabel(message) }}
                                            </span>
                                            <span v-if="message.edited_at" :class="message.sender_id === authUserId ? 'text-blue-100' : 'text-slate-400'">
                                                · edited
                                            </span>
                                        </div>

                                        <div
                                            v-if="editingId === message.id"
                                            class="space-y-3 rounded-2xl bg-white/95 p-3 text-primary-950 shadow-inner"
                                        >
                                            <textarea
                                                v-model="editingBody"
                                                rows="4"
                                                class="w-full rounded-2xl border border-primary-100 bg-white px-3 py-3 text-sm text-slate-900 shadow-inner placeholder:text-slate-400 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/40"
                                            ></textarea>
                                            <div class="flex gap-2">
                                                <button
                                                    type="button"
                                                    class="rounded-xl bg-secondary px-3 py-2 text-xs font-bold text-white shadow-md shadow-secondary/30 disabled:opacity-50"
                                                    :disabled="editingSaving"
                                                    @click="submitEdit(message.id)"
                                                >
                                                    Save edit
                                                </button>
                                                <button
                                                    type="button"
                                                    class="rounded-xl border border-primary-200 px-3 py-2 text-xs font-bold text-primary-900"
                                                    @click="cancelEdit"
                                                >
                                                    Cancel
                                                </button>
                                            </div>
                                        </div>
                                        <p v-else class="text-sm leading-relaxed">{{ message.body }}</p>

                                        <div v-if="message.sender_id === authUserId" class="mt-2 flex justify-end gap-2 text-[11px] font-bold">
                                            <button
                                                v-if="editWindowOpen(message)"
                                                type="button"
                                                class="rounded-full bg-white/15 px-3 py-1 text-white"
                                                @click="openEdit(message)"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                class="rounded-full bg-white/15 px-3 py-1 text-white"
                                                @click="destroyMessage(message.id)"
                                            >
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form class="border-t border-primary-100 bg-white px-3 py-3 sm:px-4" @submit.prevent="sendMessage">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <label class="min-w-0 flex-1 text-xs font-semibold text-slate-600">
                                Message
                                <textarea
                                    v-model="composerBody"
                                    rows="2"
                                    class="mt-2 max-h-40 w-full resize-none rounded-2xl border border-primary-100 bg-slate-50 px-4 py-3 text-sm text-slate-800 shadow-inner focus:border-primary-300 focus:outline-none focus:ring-2 focus:ring-primary-200"
                                    placeholder="Write something meaningful… Shift+Enter for a new line"
                                    @keydown.enter.exact.prevent="sendMessage"
                                ></textarea>
                            </label>
                            <button
                                type="submit"
                                class="inline-flex h-11 shrink-0 items-center justify-center self-center rounded-2xl bg-secondary px-8 text-sm font-bold text-white shadow-lg shadow-secondary/30 transition hover:-translate-y-0.5 disabled:opacity-40 sm:h-12 sm:self-center"
                                :disabled="composerSending || !composerBody.trim()"
                            >
                                Send
                            </button>
                        </div>
                        <p v-if="composerError" class="mt-2 text-xs font-semibold text-rose-600">{{ composerError }}</p>
                    </form>
                </template>
            </section>

            <div v-if="reportOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 px-4 py-8">
                <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl">
                    <h3 class="text-lg font-bold text-primary-950">Report member</h3>
                    <p class="mt-2 text-sm text-slate-600">Our safety team reviews every report. False reports may lead to action on your account.</p>
                    <div class="mt-4 space-y-3">
                        <label class="text-xs font-semibold text-slate-600">
                            Reason
                            <select
                                v-model="reportForm.reason"
                                class="mt-1 w-full rounded-2xl border border-primary-100 px-3 py-2 text-sm text-slate-800"
                            >
                                <option>Harassment</option>
                                <option>Fake profile</option>
                                <option>Underage concern</option>
                                <option>Spam / scam</option>
                                <option>Other</option>
                            </select>
                        </label>
                        <label class="text-xs font-semibold text-slate-600">
                            Details
                            <textarea
                                v-model="reportForm.details"
                                rows="3"
                                class="mt-1 w-full rounded-2xl border border-primary-100 px-3 py-2 text-sm text-slate-800"
                            ></textarea>
                        </label>
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold" @click="reportOpen = false">
                            Cancel
                        </button>
                        <button
                            type="button"
                            class="rounded-xl bg-secondary px-4 py-2 text-sm font-bold text-white"
                            :disabled="reportForm.processing"
                            @click="submitReport"
                        >
                            Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { laravelFetchJson } from '@/lib/api';
import { Link, router, useForm } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    conversations: Array,
    matchUsers: Array,
    activeConversation: [Object, null],
    messages: Array,
    pagination: Object,
    requiresMatch: Boolean,
    editWindowMinutes: Number,
    authUserId: Number,
});

const drawerOpen = ref(false);
const messageListEl = ref(null);

const messagesLocal = ref([]);

watch(
    () => [props.activeConversation?.id, props.messages],
    () => {
        messagesLocal.value = [...(props.messages || [])];
    },
    { immediate: true, deep: true },
);

const composerBody = ref('');
const composerSending = ref(false);
const composerError = ref('');

const editingId = ref(null);
const editingBody = ref('');
const editingSaving = ref(false);

const timeline = computed(() => {
    /** @type {Record<string, any[]>} */
    const buckets = {};

    messagesLocal.value.forEach((message) => {
        const ts = typeof message.created_at === 'string' ? message.created_at : message.created_at;
        const d = new Date(ts);
        const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        if (!buckets[key]) {
            buckets[key] = [];
        }
        buckets[key].push(message);
    });

    return Object.keys(buckets)
        .sort()
        .map((key) => ({ dateKey: key, messages: buckets[key] }));
});

const rtf = new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' });

function humanize(ms) {
    const diff = ms;
    const abs = Math.abs(diff);
    const minute = 60 * 1000;
    const hour = 60 * minute;
    const day = 24 * hour;

    if (abs < minute) {
        return rtf.format(Math.round(diff / 1000), 'second');
    }

    if (abs < hour) {
        return rtf.format(Math.round(diff / minute), 'minute');
    }

    if (abs < day) {
        return rtf.format(Math.round(diff / hour), 'hour');
    }

    if (abs < day * 7) {
        return rtf.format(Math.round(diff / day), 'day');
    }

    const week = day * 7;

    return rtf.format(Math.round(diff / week), 'week');
}

function timeLabel(message) {
    const createdAt = typeof message.created_at === 'string' ? message.created_at : message.created_at;
    const d = new Date(createdAt).getTime();

    return humanize(d - Date.now());
}

function dayHeading(dateKey) {
    const parsed = new Date(`${dateKey}T00:00:00`);

    const todayKey = `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}-${String(new Date().getDate()).padStart(2, '0')}`;
    const yesterdayDate = new Date();
    yesterdayDate.setDate(yesterdayDate.getDate() - 1);
    const yesterdayKey = `${yesterdayDate.getFullYear()}-${String(yesterdayDate.getMonth() + 1).padStart(2, '0')}-${String(yesterdayDate.getDate()).padStart(2, '0')}`;

    if (dateKey === todayKey) {
        return 'Today';
    }

    if (dateKey === yesterdayKey) {
        return 'Yesterday';
    }

    return parsed.toLocaleDateString(undefined, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
}

function conversationTitle(other) {
    if (!other) {
        return 'Conversation';
    }

    return other.full_name || other.username || 'Member';
}

function silenceReload(partial) {
    router.reload({
        only: partial,
        showProgress: false,
        preserveScroll: true,
        preserveState: true,
    });
}

function upsertMessage(message) {
    if (!message?.id) {
        return;
    }

    const next = [...messagesLocal.value];
    const idx = next.findIndex((m) => m.id === message.id);

    if (idx === -1) {
        next.push(message);
    } else {
        next[idx] = { ...next[idx], ...message };
    }

    next.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
    messagesLocal.value = next;
}

function patchMessage(partial) {
    if (!partial?.id) {
        return;
    }

    messagesLocal.value = messagesLocal.value.map((m) => (m.id === partial.id ? { ...m, ...partial } : m));
}

function startChat(userId) {
    drawerOpen.value = false;

    router.post(
        route('conversations.store'),
        { user_id: userId },
        {
            preserveScroll: true,
            showProgress: false,
        },
    );
}

function scrollToBottom() {
    nextTick(() => {
        const el = messageListEl.value;

        if (!el) {
            return;
        }

        el.scrollTop = el.scrollHeight;
    });
}

watch(
    () => messagesLocal.value.length,
    () => scrollToBottom(),
);

watch(
    () => props.messages?.length,
    () => scrollToBottom(),
);

onMounted(() => {
    scrollToBottom();

    if (!props.activeConversation?.id || typeof window === 'undefined' || !window.Echo) {
        return;
    }

    const conversationId = props.activeConversation.id;
    window.Echo.private(`conversation.${conversationId}`)
        .listen('.message.sent', (payload) => {
            const incoming = payload?.message;
            upsertMessage(incoming);

            silenceReload(['conversations', 'notifications']);
        })
        .listen('.message.updated', (payload) => {
            patchMessage(payload?.message);
            silenceReload(['conversations']);
        })
        .listen('.message.deleted', (payload) => {
            const mid = payload?.message_id;

            if (mid) {
                messagesLocal.value = messagesLocal.value.filter((m) => m.id !== mid);
            }

            silenceReload(['conversations']);
        });

    window.__teasely_leave_conversation = () => window.Echo?.leave?.(`conversation.${conversationId}`);
});

onBeforeUnmount(() => {
    if (typeof window.__teasely_leave_conversation === 'function') {
        window.__teasely_leave_conversation();
        delete window.__teasely_leave_conversation;
    }
});

async function sendMessage() {
    composerError.value = '';

    if (!props.activeConversation?.id) {
        return;
    }

    const trimmed = composerBody.value.trim();

    if (!trimmed || composerSending.value) {
        return;
    }

    composerSending.value = true;

    try {
        const data = await laravelFetchJson('POST', route('conversations.messages.store', props.activeConversation.id), {
            body: trimmed,
        });

        upsertMessage(data.message);

        composerBody.value = '';

        silenceReload(['conversations', 'notifications']);
        scrollToBottom();
    } catch (e) {
        composerError.value = e.message || 'Could not send message.';
    } finally {
        composerSending.value = false;
    }
}

function editWindowOpen(message) {
    const timestamp = typeof message.created_at === 'string' ? message.created_at : message.created_at;
    const created = new Date(timestamp).getTime();
    const minutes = props.editWindowMinutes;
    const limit = Date.now() - minutes * 60 * 1000;

    return message.sender_id === props.authUserId && created >= limit;
}

function openEdit(message) {
    editingId.value = message.id;
    editingBody.value = message.body;
}

function cancelEdit() {
    editingId.value = null;
    editingBody.value = '';
}

async function submitEdit(messageId) {
    if (editingSaving.value) {
        return;
    }

    editingSaving.value = true;

    try {
        const data = await laravelFetchJson('PATCH', route('chat-messages.update', messageId), {
            body: editingBody.value,
        });

        patchMessage(data.message);
        silenceReload(['conversations']);
        cancelEdit();
    } catch {
        //
    } finally {
        editingSaving.value = false;
    }
}

async function destroyMessage(messageId) {
    if (!window.confirm('Delete this message permanently?')) {
        return;
    }

    try {
        await laravelFetchJson('DELETE', route('chat-messages.destroy', messageId));

        messagesLocal.value = messagesLocal.value.filter((m) => m.id !== messageId);
        silenceReload(['conversations']);
    } catch {
        //
    }
}

const reportOpen = ref(false);

const reportForm = useForm({
    reason: 'Harassment',
    details: '',
    conversation_id: null,
});

function openReport() {
    reportForm.reason = 'Harassment';
    reportForm.details = '';
    reportForm.conversation_id = props.activeConversation?.id ?? null;
    reportOpen.value = true;
}

function submitReport() {
    if (!props.activeConversation?.other_user?.id) {
        return;
    }

    reportForm.post(route('users.report', props.activeConversation.other_user.id), {
        preserveScroll: true,
        showProgress: false,
        onSuccess: () => {
            reportOpen.value = false;
        },
    });
}
</script>
