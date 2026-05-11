<template>
    <div ref="root" class="relative">
        <button
            type="button"
            class="relative flex h-11 w-11 items-center justify-center rounded-xl border transition sm:h-10 sm:w-10"
            :class="bellVariant"
            aria-label="Notifications"
            aria-haspopup="true"
            :aria-expanded="open"
            @click.stop="toggle"
        >
            <HiBell class="h-[1.35rem] w-[1.35rem]" />
            <span
                v-if="unreadCount > 0"
                class="absolute -right-0.5 -top-0.5 flex min-h-[18px] min-w-[18px] items-center justify-center rounded-full bg-secondary-600 px-[5px] text-[11px] font-bold text-white shadow-sm ring-2"
                :class="bellDark ? 'ring-black/85' : 'ring-white'"
            >
                {{ unreadCount > 99 ? '99+' : unreadCount }}
            </span>
        </button>

        <Teleport to="body">
            <Transition
                enter-active-class="transition-opacity duration-200 ease-out"
                leave-active-class="transition-opacity duration-150 ease-in"
                enter-from-class="opacity-0"
                leave-to-class="opacity-0"
            >
                <div v-if="open" data-teasely-notification-portal class="fixed inset-0 z-[60] sm:hidden">
                    <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]" @click="close" />

                    <div
                        class="absolute inset-x-0 bottom-0 flex max-h-[min(78vh,560px)] flex-col overflow-hidden rounded-t-3xl border border-white/[0.1] bg-zinc-950 shadow-[0_-20px_50px_-10px_rgba(0,0,0,.6)]"
                        @click.stop
                    >
                        <div class="mx-auto mb-3 mt-4 h-1 w-14 shrink-0 rounded-full bg-white/25" />

                        <div class="flex shrink-0 items-center justify-between border-b border-white/[0.08] px-5 pb-3">
                            <h3 class="text-base font-bold text-white">Notifications</h3>
                            <button
                                v-if="unreadCount > 0 && !busy"
                                type="button"
                                class="rounded-lg px-3 py-1 text-xs font-bold text-secondary-300 transition hover:bg-white/[0.06]"
                                @click="markAllRead"
                            >
                                Clear all
                            </button>
                        </div>

                        <div class="min-h-[120px] flex-1 overflow-y-auto px-3 pb-6">
                            <div v-if="loadError" class="px-3 py-10 text-center text-sm text-secondary-400">{{ loadError }}</div>
                            <div v-else-if="loading" class="flex items-center justify-center py-14">
                                <HiArrowPath class="h-7 w-7 animate-spin text-primary-400" />
                            </div>
                            <ul v-else-if="items.length" class="space-y-1 py-3">
                                <li v-for="n in items" :key="n.id">
                                    <button
                                        type="button"
                                        class="flex w-full flex-col rounded-2xl border px-4 py-3 text-left transition"
                                        :class="
                                            n.read_at
                                                ? 'border-transparent bg-white/[0.03]'
                                                : 'border-secondary-400/35 bg-secondary-500/[0.1]'
                                        "
                                        @click="activate(n)"
                                    >
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full"
                                                :class="n.read_at ? 'bg-zinc-600' : 'bg-secondary-400 shadow shadow-secondary-500/50'"
                                                aria-hidden="true"
                                            />
                                            <div class="min-w-0 flex-1">
                                                <p class="flex flex-wrap items-baseline gap-x-2 text-sm font-bold text-white">
                                                    <span>{{ n.title }}</span>
                                                    <span v-if="n.subtitle" class="text-xs font-semibold text-zinc-400">
                                                        {{ n.subtitle }}
                                                    </span>
                                                </p>
                                                <p v-if="n.preview" class="mt-1 line-clamp-2 text-xs leading-relaxed text-zinc-400">
                                                    {{ n.preview }}
                                                </p>
                                                <p class="mt-2 text-[11px] uppercase tracking-wide text-zinc-500">
                                                    {{ shortTime(n.created_at) }}
                                                </p>
                                            </div>
                                        </div>
                                    </button>
                                </li>
                            </ul>
                            <p v-else class="py-14 text-center text-sm text-zinc-500">
                                You&apos;re fully caught up. We&apos;ll toast you when something fun happens ☕✨
                            </p>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>

        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="-translate-y-1 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-100 ease-in"
            leave-to-class="-translate-y-1 opacity-0"
        >
            <div
                v-if="open"
                class="pointer-events-auto absolute right-0 z-[70] mt-2 hidden max-h-[min(70vh,420px)] w-[min(calc(100vw-6rem),22rem)] flex-col overflow-hidden rounded-3xl border border-black/10 bg-white shadow-2xl shadow-primary-950/25 sm:flex"
                @click.stop
            >
                <div class="flex shrink-0 items-center justify-between border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-bold text-slate-900">Notifications</h3>
                    <button
                        v-if="unreadCount > 0 && !busy"
                        type="button"
                        class="rounded-lg px-2 py-1 text-xs font-semibold text-primary-700 hover:bg-primary-50"
                        @click="markAllRead"
                    >
                        Mark all read
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto px-3">
                    <div v-if="loadError" class="px-2 py-8 text-center text-sm text-secondary-600">{{ loadError }}</div>
                    <div v-else-if="loading" class="flex items-center justify-center py-14">
                        <HiArrowPath class="h-6 w-6 animate-spin text-primary-600" />
                    </div>
                    <ul v-else-if="items.length" class="space-y-1 py-2">
                        <li v-for="n in items" :key="'d-' + n.id">
                            <button
                                type="button"
                                class="flex w-full flex-col rounded-2xl border px-3 py-3 text-left transition"
                                :class="
                                    n.read_at
                                        ? 'border-transparent hover:bg-slate-50'
                                        : 'border-primary-100 bg-primary-50/80 hover:bg-primary-50'
                                "
                                @click="activate(n)"
                            >
                                <div class="flex items-start gap-2">
                                    <span
                                        class="mt-1 h-2 w-2 shrink-0 rounded-full"
                                        :class="n.read_at ? 'bg-slate-300' : 'bg-secondary-500'"
                                        aria-hidden="true"
                                    />
                                    <div class="min-w-0 flex-1">
                                        <p class="flex flex-wrap items-baseline gap-x-2 text-sm font-bold text-slate-900">
                                            <span>{{ n.title }}</span>
                                            <span v-if="n.subtitle" class="text-xs font-semibold text-slate-500">
                                                {{ n.subtitle }}
                                            </span>
                                        </p>
                                        <p v-if="n.preview" class="mt-1 line-clamp-2 text-xs text-slate-600">{{ n.preview }}</p>
                                        <p class="mt-1 text-[11px] text-slate-400">{{ shortTime(n.created_at) }}</p>
                                    </div>
                                </div>
                            </button>
                        </li>
                    </ul>
                    <p v-else class="py-12 text-center text-sm text-slate-500">
                        Quiet inbox energy. Fresh matches and chats will ping you soon.
                    </p>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { HiArrowPath, HiBell } from '@kalimahapps/vue-icons/hi';
import { laravelFetchJson } from '@/lib/api';
import { router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
    bellDark: { type: Boolean, default: false },
});

const page = usePage();

const open = ref(false);
const loading = ref(false);
const busy = ref(false);
const items = ref([]);
const loadError = ref('');

const root = ref(null);

const sharedCount = computed(() => Number(page.props.notifications?.unread_count ?? 0));

const unreadCount = ref(sharedCount.value);

watch(
    () => sharedCount.value,
    (c) => {
        unreadCount.value = c;
    },
);

watch(open, async (val) => {
    if (!val) {
        items.value = [];
        loadError.value = '';

        return;
    }

    await loadNotifications();
});

const bellVariant = computed(() =>
    props.bellDark
        ? 'border-white/[0.12] bg-white/[0.06] text-zinc-100 hover:bg-white/[0.09]'
        : 'border-primary-100 bg-white text-primary-800 hover:bg-primary-50/80',
);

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

function toggle() {
    open.value = !open.value;
}

function close() {
    open.value = false;
}

async function loadNotifications() {
    loading.value = true;
    loadError.value = '';

    try {
        const data = await laravelFetchJson('GET', route('in-app.notifications.index'));

        items.value = data.items ?? [];
        unreadCount.value = Number(data.unread_count ?? unreadCount.value);
    } catch (e) {
        loadError.value = e.message || 'Could not load notifications.';
    } finally {
        loading.value = false;
    }
}

async function markRead(remoteId) {
    const data = await laravelFetchJson('PATCH', route('in-app.notifications.read', remoteId), {});

    unreadCount.value = Number(data.unread_count ?? unreadCount.value);

    items.value = items.value.map((n) =>
        n.id === remoteId
            ? { ...n, read_at: n.read_at || new Date().toISOString() }
            : n,
    );
}

async function activate(n) {
    if (!n.read_at) {
        busy.value = true;

        try {
            await markRead(n.id);
        } catch {
            //
        } finally {
            busy.value = false;
        }
    }

    close();

    if (n.action_url) {
        router.visit(n.action_url);

        return;
    }

    if (n.meta?.conversation_id) {
        router.visit(route('messages.show', n.meta.conversation_id));

        return;
    }

    router.visit(route('dashboard'));
}

async function markAllRead() {
    busy.value = true;

    try {
        await laravelFetchJson('PATCH', route('in-app.notifications.read-all'), {});

        unreadCount.value = 0;
        items.value = items.value.map((n) => ({ ...n, read_at: n.read_at || new Date().toISOString() }));

        router.reload({
            preserveScroll: true,
            only: ['notifications'],
            showProgress: false,
        });

        close();
    } catch (e) {
        loadError.value = e.message || 'Could not clear notifications.';
    } finally {
        busy.value = false;
    }
}

function onDocMouseDown(ev) {
    if (!open.value) {
        return;
    }

    const node = /** @type {Node | undefined} */ (ev.target instanceof Node ? ev.target : undefined);

    if (!node || !root.value || root.value.contains(node)) {
        return;
    }

    if (typeof HTMLElement !== 'undefined' && node instanceof HTMLElement) {
        const portal = node.closest('[data-teasely-notification-portal]');

        if (portal) {
            return;
        }
    }

    close();
}

function onEscape(ev) {
    if (ev.key === 'Escape') {
        close();
    }
}

let pollNotificationsTimer;

onMounted(() => {
    document.addEventListener('mousedown', onDocMouseDown);
    document.addEventListener('keydown', onEscape);

    pollNotificationsTimer = setInterval(() => {
        if (typeof document !== 'undefined' && document.visibilityState !== 'visible') {
            return;
        }

        router.reload({
            only: ['notifications'],
            showProgress: false,
            preserveScroll: true,
            preserveState: true,
        });
    }, 28000);
});

onUnmounted(() => {
    document.removeEventListener('mousedown', onDocMouseDown);
    document.removeEventListener('keydown', onEscape);

    document.body.style.overflow = '';

    if (pollNotificationsTimer) {
        clearInterval(pollNotificationsTimer);
    }
});

watch(open, () => {
    if (typeof document === 'undefined') {
        return;
    }

    const isMobile = typeof window !== 'undefined' ? window.matchMedia('(max-width: 639px)').matches : false;

    document.body.style.overflow = open.value && isMobile ? 'hidden' : '';
});
</script>
