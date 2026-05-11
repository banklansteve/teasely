<template>
    <div class="pb-20 pt-4 sm:pt-6">
        <Head title="Warm up" />

        <div class="mx-auto max-w-3xl">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <Link
                    :href="route('discover.index')"
                    class="text-sm font-semibold text-primary-700 hover:text-primary-900"
                >
                    ← Back to deck
                </Link>

                <p
                    v-if="flashStatus"
                    class="inline-flex rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-900"
                >
                    {{ flashStatus }}
                </p>

                <span
                    v-if="match.discovery_unlocked_at"
                    class="rounded-full bg-emerald-50 px-4 py-1.5 text-xs font-bold text-emerald-800 ring-1 ring-emerald-200"
                >
                    Chat unlocked
                </span>
            </div>

            <div class="overflow-hidden rounded-[2rem] border border-primary-100 bg-white shadow-2xl shadow-primary-900/10">
                <div class="border-b border-primary-100 bg-gradient-to-r from-primary-600 to-primary-500 px-6 py-8 text-white sm:px-10">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/80">Mini experience</p>
                    <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                        Warm up with {{ other.first_name }}
                    </h1>
                    <p class="mt-2 text-sm text-white/90">
                        {{ Math.round(match.compatibility_score || 0) }}% chemistry — complete the steps to unlock chat.
                    </p>
                </div>

                <div class="space-y-8 px-6 py-8 sm:px-10">
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-sm font-bold"
                                :class="activeStep >= 1 ? 'border-primary-200 bg-primary-50 text-primary-800' : 'text-slate-500'"
                            >
                                1
                            </span>
                            <p class="text-sm font-semibold text-slate-700">Prompt</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-sm font-bold"
                                :class="activeStep >= 2 ? 'border-primary-200 bg-primary-50 text-primary-800' : 'text-slate-500'"
                            >
                                2
                            </span>
                            <p class="text-sm font-semibold text-slate-700">Vibe cards</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-sm font-bold"
                                :class="activeStep >= 3 ? 'border-primary-200 bg-primary-50 text-primary-800' : 'text-slate-500'"
                            >
                                3
                            </span>
                            <p class="text-sm font-semibold text-slate-700">Quiz</p>
                        </div>
                    </div>

                    <!-- Step 1 -->
                    <section v-if="activeStep === 1" class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-sm font-bold uppercase tracking-wide text-primary-800">Shared prompt</h2>
                            <span class="text-[11px] font-semibold text-slate-500">
                                You: {{ viewer.prompt_done ? 'Done' : 'Pending' }} · Them: {{ partner.prompt_done ? 'Done' : 'Pending' }}
                            </span>
                        </div>

                        <p class="mt-3 text-sm font-medium text-slate-800">{{ shared_prompt }}</p>

                        <textarea
                            v-model="promptForm.body"
                            rows="3"
                            class="mt-4 w-full resize-none rounded-2xl border border-primary-100 bg-white px-4 py-3 text-sm text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200 disabled:bg-slate-100"
                            placeholder="Share your honest take…"
                            :disabled="viewer.prompt_done"
                        ></textarea>

                        <button
                            type="button"
                            class="mt-3 w-full rounded-2xl bg-primary-600 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-primary-600/30 disabled:opacity-50"
                            :disabled="promptForm.processing || viewer.prompt_done || !promptForm.body.trim()"
                            @click="submitPrompt"
                        >
                            {{ viewer.prompt_done ? 'Saved' : 'Save & continue' }}
                        </button>

                        <div v-if="promptBothDone" class="mt-4 space-y-3 rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 text-sm text-emerald-950">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-800">Their line</p>
                                <p class="mt-1 whitespace-pre-wrap text-emerald-900/95">{{ partnerPrompt }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-800">Yours</p>
                                <p class="mt-1 whitespace-pre-wrap text-emerald-900/95">{{ yourPrompt }}</p>
                            </div>
                        </div>
                    </section>

                    <!-- Step 2 -->
                    <section v-if="activeStep === 2" class="rounded-2xl border border-slate-100 bg-white p-5 shadow-inner shadow-slate-100">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-sm font-bold uppercase tracking-wide text-primary-800">Vibe cards</h2>
                            <span class="text-[11px] font-semibold text-slate-500">Pick up to two that feel like them</span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <button
                                v-for="card in personality_cards"
                                :key="card.id"
                                type="button"
                                class="rounded-full border px-4 py-2 text-xs font-bold transition"
                                :class="
                                    selectedCards.includes(card.id)
                                        ? 'border-secondary-400 bg-secondary-50 text-secondary-900'
                                        : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-primary-200'
                                "
                                :disabled="viewer.cards_done"
                                @click="toggleCard(card.id)"
                            >
                                {{ card.label }}
                            </button>
                        </div>

                        <button
                            type="button"
                            class="mt-4 w-full rounded-2xl bg-secondary px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-secondary/30 disabled:opacity-50"
                            :disabled="cardsForm.processing || viewer.cards_done || selectedCards.length === 0"
                            @click="submitCards"
                        >
                            {{ viewer.cards_done ? 'Saved' : 'Save & continue' }}
                        </button>
                    </section>

                    <!-- Step 3 -->
                    <section v-if="activeStep === 3" class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-primary-800">Compatibility micro-quiz</h2>
                        <p class="mt-1 text-xs text-slate-600">Same questions for both of you — we celebrate alignment.</p>

                        <div
                            v-if="viewer.quiz_done && !match.discovery_unlocked_at"
                            class="mt-4 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3 text-sm text-amber-950"
                        >
                            You&apos;re done here — we&apos;re waiting on your match to finish their quiz. You&apos;ll get chat as soon as both sides
                            complete this step. You can head back to <Link :href="route('matches.index')" class="font-bold text-primary-800 underline">Matches</Link> anytime.
                        </div>

                        <div v-for="q in quiz" :key="q.id" class="mt-5">
                            <p class="text-sm font-semibold text-slate-900">{{ q.question }}</p>
                            <div class="mt-2 space-y-2">
                                <label
                                    v-for="(label, key) in q.options"
                                    :key="key"
                                    class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 hover:border-primary-200"
                                >
                                    <input
                                        v-model="quizAnswers[q.id]"
                                        type="radio"
                                        class="text-primary-600"
                                        :name="q.id"
                                        :value="key"
                                        :disabled="viewer.quiz_done"
                                    />
                                    <span>{{ label }}</span>
                                </label>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="mt-6 w-full rounded-2xl bg-primary-600 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-primary-600/30 disabled:opacity-50"
                            :disabled="quizForm.processing || viewer.quiz_done || !quizComplete"
                            @click="submitQuiz"
                        >
                            {{ viewer.quiz_done ? 'Saved' : 'Submit quiz & unlock chat' }}
                        </button>
                    </section>

                    <!-- Final -->
                    <section v-if="activeStep === 4" class="rounded-2xl border border-slate-100 bg-white p-5 shadow-inner shadow-slate-100">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-sm font-bold uppercase tracking-wide text-primary-800">Chat unlocked</h2>
                                <p class="mt-2 text-sm text-slate-600">
                                    You both finished the warm-up. You can now message intentionally.
                                </p>
                            </div>
                            <span
                                v-if="other.presence"
                                class="inline-flex rounded-full bg-primary-50 px-3 py-1 text-[11px] font-bold text-primary-800 ring-1 ring-primary-200"
                            >
                                {{ other.presence.is_online ? 'Online now' : `Last seen ${other.presence.last_active_human || 'recently'}` }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                            <button
                                type="button"
                                class="flex-1 rounded-2xl bg-primary-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-primary-600/30"
                                @click="openChat"
                            >
                                Open chat
                            </button>
                            <Link
                                v-if="other.slug"
                                :href="route('profile.public', { slug: other.slug })"
                                class="flex-1 rounded-2xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-800 text-center"
                            >
                                View public card
                            </Link>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

defineOptions({ layout: AppLayout });

const page = usePage();

const props = defineProps({
    match: { type: Object, required: true },
    shared_prompt: { type: String, default: '' },
    progress: { type: Object, default: () => ({}) },
    viewer: { type: Object, required: true },
    partner: { type: Object, required: true },
    other: { type: Object, required: true },
    personality_cards: { type: Array, default: () => [] },
    quiz: { type: Array, default: () => [] },
});

const flashStatus = computed(() => page.props.flash?.status ?? '');

const promptForm = useForm({ body: '' });
const cardsForm = useForm({ card_ids: [] });
const quizForm = useForm({ answers: {} });

const selectedCards = ref([]);

const quizAnswers = ref({});

const myId = computed(() => String(page.props.auth?.user?.id ?? ''));
const partnerId = computed(() => String(props.other.id ?? ''));

watch(
    () => props.quiz,
    (list) => {
        const o = {};
        (list || []).forEach((q) => {
            o[q.id] = props.progress?.quiz?.[myId.value]?.[q.id] || '';
        });
        quizAnswers.value = o;
    },
    { immediate: true },
);

watch(
    () => props.progress?.cards,
    (cardsMap) => {
        const existing = (cardsMap ?? {})[myId.value] ?? [];
        selectedCards.value = Array.isArray(existing) ? existing : [];
    },
    { immediate: true },
);

watch(
    () => (props.progress?.prompt || {})[myId.value],
    (text) => {
        if (typeof text === 'string') {
            promptForm.body = text;
        }
    },
    { immediate: true },
);

const quizComplete = computed(
    () => props.quiz.length > 0 && props.quiz.every((q) => quizAnswers.value[q.id]),
);

const promptBothDone = computed(() => {
    const pr = props.progress?.prompt || {};

    return Boolean(pr[myId.value] && pr[partnerId.value]);
});

const yourPrompt = computed(() => (props.progress?.prompt || {})[myId.value] || '');
const partnerPrompt = computed(() => (props.progress?.prompt || {})[partnerId.value] || '');

const activeStep = computed(() => {
    if (props.match.discovery_unlocked_at) {
        return 4;
    }

    if (!props.viewer.prompt_done) {
        return 1;
    }

    if (!props.viewer.cards_done) {
        return 2;
    }

    return 3;
});

function toggleCard(id) {
    if (props.viewer.cards_done) {
        return;
    }

    const set = new Set(selectedCards.value);

    if (set.has(id)) {
        set.delete(id);
    } else if (set.size < 2) {
        set.add(id);
    }

    selectedCards.value = [...set];
}

function submitPrompt() {
    promptForm.post(route('discover.prompt', props.match.id), {
        preserveScroll: true,
        showProgress: false,
        onSuccess: () => promptForm.reset('body'),
    });
}

function submitCards() {
    cardsForm.card_ids = selectedCards.value;
    cardsForm.post(route('discover.cards', props.match.id), { preserveScroll: true, showProgress: false });
}

function submitQuiz() {
    quizForm.answers = { ...quizAnswers.value };
    quizForm.post(route('discover.quiz', props.match.id), { preserveScroll: true, showProgress: false });
}

function openChat() {
    router.post(route('conversations.store'), { user_id: props.other.id }, { preserveScroll: true, showProgress: false });
}
</script>
