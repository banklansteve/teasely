<template>
    <Head title="Onboarding" />

    <div class="flex min-h-[calc(100vh-4.5rem)] flex-col justify-center py-10 sm:min-h-[calc(100vh-5rem)] sm:py-12">
        <div class="mx-auto w-full max-w-3xl">
            <div class="rounded-3xl border border-primary-100 bg-white shadow-xl shadow-primary-900/10">
                <div class="border-b border-primary-100 bg-gradient-to-r from-primary-700 to-primary-600 p-6 text-white sm:p-8">
                    <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Personality-first onboarding</h1>
                    <p class="mt-2 text-sm text-blue-50/95 sm:text-base">
                        Core steps stay light; optional emotional prompts quietly boost tomorrow&apos;s curated deck.
                    </p>
                    <p v-if="status" class="mt-3 text-sm font-medium text-secondary-200">{{ status }}</p>
                    <div
                        v-if="showVerifiedWelcome"
                        class="mt-4 rounded-2xl border border-white/25 bg-white/10 px-4 py-3 text-sm text-white/95 backdrop-blur-sm"
                    >
                        <p class="font-semibold text-white">Email verified — you&apos;re in the right place</p>
                        <p class="mt-1 text-white/90">
                            Finish this short guided setup, then open <strong>Discover</strong> or <strong>Matches</strong> for today&apos;s curated intros.
                            Each intro has a gentle warm-up before chat unlocks.
                        </p>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="mb-6 rounded-2xl border border-slate-100 bg-slate-50/90 p-4 text-sm leading-relaxed text-slate-700">
                        <p class="font-bold text-slate-900">Your path to the daily deck</p>
                        <ol class="mt-2 list-decimal space-y-1 pl-4">
                            <li>Confirm your email from your inbox (you&apos;re here once that&apos;s done).</li>
                            <li>Complete these five steps — core first, optional emotional prompts boost tomorrow&apos;s matches.</li>
                            <li>Tap <strong>Finish &amp; open your deck</strong> — we build today&apos;s curated batch for you.</li>
                            <li>Use <strong>Discover</strong> or <strong>Matches</strong> to open someone, then finish the mini warm-up together.</li>
                        </ol>
                    </div>

                    <div class="mb-8 flex flex-wrap gap-2 text-[11px] font-bold sm:text-xs">
                        <span
                            v-for="n in 5"
                            :key="n"
                            class="rounded-full px-3 py-1.5"
                            :class="step >= n ? 'bg-primary-100 text-primary-800' : 'bg-slate-100 text-slate-500'"
                        >
                            {{ n === 5 ? 'Finish' : `Step ${n}` }}
                        </span>
                    </div>

                    <!-- Step 1: intention + relationship goals -->
                    <div v-if="step === 1" class="space-y-6">
                        <h2 class="text-xl font-semibold text-slate-900 sm:text-2xl">Relationship intention</h2>
                        <label class="block text-sm font-medium text-slate-700">Primary focus</label>
                        <select
                            v-model="form.intention"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
                        >
                            <option disabled value="">Choose one</option>
                            <option>Long-term partnership</option>
                            <option>Casual dating</option>
                            <option>Friendship first</option>
                            <option>Marriage-minded</option>
                            <option>Activity partner</option>
                            <option>Open to possibilities</option>
                        </select>
                        <div>
                            <p class="text-sm font-medium text-slate-700">Also open to (tap any)</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <button
                                    v-for="opt in relationshipGoalOptions"
                                    :key="opt"
                                    type="button"
                                    class="rounded-full border px-3 py-1.5 text-sm font-medium transition"
                                    :class="
                                        form.relationship_goals.includes(opt)
                                            ? 'border-primary-400 bg-primary-50 text-primary-800'
                                            : 'border-slate-300 text-slate-600 hover:border-primary-200'
                                    "
                                    @click="toggleSelection('relationship_goals', opt)"
                                >
                                    {{ opt }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: lifestyle -->
                    <div v-else-if="step === 2" class="space-y-5">
                        <h2 class="text-xl font-semibold text-slate-900 sm:text-2xl">Lifestyle &amp; rhythm</h2>
                        <p class="text-sm text-slate-600">Honest defaults help us line you with people who share your cadence.</p>
                        <OnboardingSelect v-model="form.sleep_schedule" label="Sleep schedule" :options="sleepOptions" />
                        <OnboardingSelect v-model="form.social_energy" label="Social energy" :options="socialOptions" />
                        <div class="grid gap-4 sm:grid-cols-2">
                            <OnboardingSelect v-model="form.drinking" label="Drinking" :options="freqOptions" />
                            <OnboardingSelect v-model="form.smoking" label="Smoking" :options="freqOptions" />
                        </div>
                        <OnboardingSelect v-model="form.ambition_level" label="Ambition pace" :options="ambitionOptions" />
                        <OnboardingSelect v-model="form.communication_style" label="Communication style" :options="commOptions" />
                        <OnboardingSelect v-model="form.attachment_style" label="Attachment style (self-described)" :options="attachOptions" />
                        <OnboardingSelect v-model="form.conflict_style" label="Conflict style" :options="conflictOptions" />
                    </div>

                    <!-- Step 3: emotional (optional boost) -->
                    <div v-else-if="step === 3" class="space-y-5">
                        <h2 class="text-xl font-semibold text-slate-900 sm:text-2xl">Emotional compatibility (optional)</h2>
                        <p class="rounded-2xl border border-amber-100 bg-amber-50 px-4 py-3 text-sm text-amber-950">
                            Skip anything that feels too personal — even one thoughtful line improves your chemistry score for tomorrow&apos;s
                            deck.
                        </p>
                        <OnboardingText v-model="form.emotional_upset" label="When upset, I usually…" />
                        <OnboardingText v-model="form.emotional_loved" label="I feel loved when…" />
                        <OnboardingText v-model="form.emotional_green_flag" label="My biggest green flag is…" />
                        <OnboardingText v-model="form.emotional_fails" label="A relationship struggles when…" />
                    </div>

                    <!-- Step 4: interests + teaser -->
                    <div v-else-if="step === 4" class="space-y-5">
                        <h2 class="text-xl font-semibold text-slate-900 sm:text-2xl">Interests &amp; teaser</h2>
                        <label class="block text-sm font-medium text-slate-700">Personality teaser (15+ characters)</label>
                        <AutoTextarea v-model="form.bio" placeholder="A short, vivid line — not a résumé." />
                        <p v-if="hasSuggestedInterestPills" class="text-xs text-slate-500">Tap a few interests — overlap fuels better daily picks.</p>
                        <div v-if="hasSuggestedInterestPills" class="flex flex-wrap gap-2">
                            <button
                                v-for="interest in suggestedInterests"
                                :key="interest.slug"
                                type="button"
                                class="rounded-full border px-3 py-1.5 text-sm font-medium transition"
                                :class="
                                    form.interests.includes(interest.name)
                                        ? 'border-primary-300 bg-primary-50 text-primary-700 shadow-sm'
                                        : 'border-slate-300 bg-white text-slate-600 hover:border-primary-200'
                                "
                                @click="toggleSelection('interests', interest.name)"
                            >
                                {{ interest.name }}
                            </button>
                        </div>
                    </div>

                    <!-- Step 5: preferences -->
                    <div v-else-if="step === 5" class="space-y-5">
                        <h2 class="text-xl font-semibold text-slate-900 sm:text-2xl">Matching preferences</h2>
                        <div>
                            <p class="text-sm font-medium text-slate-700">Preferred genders</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <button
                                    v-for="g in ['Male', 'Female', 'Non-binary']"
                                    :key="g"
                                    type="button"
                                    class="rounded-full border px-3 py-1.5 text-sm transition"
                                    :class="
                                        form.preferred_genders.includes(g)
                                            ? 'border-primary-300 bg-primary-50 text-primary-700'
                                            : 'border-slate-300 text-slate-600 hover:border-primary-100'
                                    "
                                    @click="toggleSelection('preferred_genders', g)"
                                >
                                    {{ g }}
                                </button>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <label class="text-sm text-slate-700">
                                Min age
                                <input
                                    v-model.number="form.min_age"
                                    type="number"
                                    min="18"
                                    max="99"
                                    class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
                                />
                            </label>
                            <label class="text-sm text-slate-700">
                                Max age
                                <input
                                    v-model.number="form.max_age"
                                    type="number"
                                    min="18"
                                    max="99"
                                    class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
                                />
                            </label>
                            <label class="text-sm text-slate-700">
                                Distance (km)
                                <input
                                    v-model.number="form.max_distance_km"
                                    type="number"
                                    min="5"
                                    max="3000"
                                    class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2 text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
                                />
                            </label>
                        </div>
                        <p class="text-sm text-slate-600">
                            Finishing generates your first <strong>curated daily deck</strong> — a small batch of high-chemistry intros instead of
                            infinite browsing.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                        <button
                            v-if="step > 1"
                            type="button"
                            class="inline-flex items-center gap-2 rounded-xl border border-primary-200 bg-white px-4 py-3 text-sm font-semibold text-primary-700 shadow-sm transition hover:bg-primary-50 disabled:opacity-50"
                            :disabled="navigating"
                            @click="prevStep"
                        >
                            <HiChevronLeft class="h-5 w-5 shrink-0" />
                            Back
                        </button>
                        <span v-else class="text-sm text-slate-500">Premium onboarding</span>

                        <button
                            v-if="step < 5"
                            type="button"
                            class="inline-flex min-w-[10rem] items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 transition hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="!canGoNext || navigating"
                            @click="nextStep"
                        >
                            <HiArrowPath v-if="navigating" class="h-5 w-5 animate-spin" />
                            <span>{{ navigating ? 'Saving…' : 'Save & Continue' }}</span>
                        </button>
                        <button
                            v-else
                            type="button"
                            class="inline-flex min-w-[12rem] items-center justify-center gap-2 rounded-xl bg-secondary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-secondary-500/30 transition hover:bg-secondary-600 disabled:opacity-70"
                            :disabled="navigating || !canGoNext"
                            @click="completeFlow"
                        >
                            <HiArrowPath v-if="navigating" class="h-5 w-5 animate-spin" />
                            <span>{{ navigating ? 'Working…' : 'Finish & open your deck' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import AutoTextarea from '@/Components/AutoTextarea.vue';
import OnboardingSelect from '@/Components/Onboarding/OnboardingSelect.vue';
import OnboardingText from '@/Components/Onboarding/OnboardingText.vue';
import { HiArrowPath, HiChevronLeft } from '@kalimahapps/vue-icons/hi';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, reactive, ref, watch } from 'vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    savedStep: { type: Number, default: 1 },
    savedAnswers: { type: Object, default: () => ({}) },
    suggestedInterests: { type: Array, default: () => [] },
});

const relationshipGoalOptions = ['Long-term', 'Casual', 'Friendship', 'Marriage', 'Activity partner', 'Exploring'];

const sleepOptions = ['Early bird', 'Night owl', 'Depends on the week', 'Irregular / shift-based'];
const socialOptions = ['Introvert', 'Ambivert', 'Extrovert', 'Situational'];
const freqOptions = ['Never', 'Rarely', 'Socially', 'Often'];
const ambitionOptions = ['Steady & balanced', 'High drive', 'Seasonal sprints', 'Still figuring it out'];
const commOptions = ['Frequent check-ins', 'Thoughtful bursts', 'Voice notes lover', 'Prefer in-person depth'];
const attachOptions = ['Secure', 'Anxious', 'Avoidant', 'Mixed / working on it'];
const conflictOptions = ['Talk it through quickly', 'Need space first', 'Write it out', 'Humor then heart'];

const step = ref(Math.min(5, Math.max(1, props.savedStep || 1)));
const page = usePage();
const navigating = ref(false);

const status = computed(() => page.props.flash?.status ?? '');

const showVerifiedWelcome = computed(() => (page.url || '').includes('verified=1'));

const form = reactive({
    intention: props.savedAnswers.intention ?? '',
    bio: props.savedAnswers.bio ?? '',
    interests: [...(props.savedAnswers.interests ?? [])],
    preferred_genders: [...(props.savedAnswers.preferred_genders ?? [])],
    relationship_goals: [...(props.savedAnswers.relationship_goals ?? [])],
    min_age: props.savedAnswers.min_age ?? 21,
    max_age: props.savedAnswers.max_age ?? 45,
    max_distance_km: props.savedAnswers.max_distance_km ?? 50,
    sleep_schedule: props.savedAnswers.sleep_schedule ?? '',
    social_energy: props.savedAnswers.social_energy ?? '',
    drinking: props.savedAnswers.drinking ?? '',
    smoking: props.savedAnswers.smoking ?? '',
    ambition_level: props.savedAnswers.ambition_level ?? '',
    communication_style: props.savedAnswers.communication_style ?? '',
    attachment_style: props.savedAnswers.attachment_style ?? '',
    conflict_style: props.savedAnswers.conflict_style ?? '',
    emotional_upset: props.savedAnswers.emotional_upset ?? '',
    emotional_loved: props.savedAnswers.emotional_loved ?? '',
    emotional_green_flag: props.savedAnswers.emotional_green_flag ?? '',
    emotional_fails: props.savedAnswers.emotional_fails ?? '',
});

const storageKey = 'teasely:onboarding:draft';

const hasSuggestedInterestPills = computed(() => (props.suggestedInterests?.length ?? 0) > 0);

const answersPayload = () => ({ ...form });

const canGoNext = computed(() => {
    if (step.value === 1) {
        return !!form.intention;
    }
    if (step.value === 2) {
        return !!(form.sleep_schedule && form.social_energy);
    }
    if (step.value === 3) {
        return true;
    }
    if (step.value === 4) {
        const bioOk = typeof form.bio === 'string' && form.bio.trim().length >= 15;
        const interestsOk = !hasSuggestedInterestPills.value || form.interests.length > 0;

        return bioOk && interestsOk;
    }
    if (step.value === 5) {
        return form.preferred_genders.length > 0;
    }

    return true;
});

function saveStepViaRouter(onSuccess) {
    navigating.value = true;

    router.post(
        route('onboarding.save-step'),
        {
            step: step.value,
            answers: answersPayload(),
        },
        {
            preserveScroll: true,
            showProgress: false,
            onSuccess,
            onError: () => {
                navigating.value = false;
            },
            onFinish: () => {
                navigating.value = false;
            },
        },
    );
}

function nextStep() {
    if (!canGoNext.value || navigating.value) {
        return;
    }

    saveStepViaRouter(() => {
        step.value = Math.min(5, step.value + 1);
    });
}

function prevStep() {
    step.value = Math.max(1, step.value - 1);
}

function completeFlow() {
    if (!canGoNext.value || navigating.value || step.value !== 5) {
        return;
    }

    navigating.value = true;

    router.post(
        route('onboarding.save-step'),
        {
            step: 5,
            answers: answersPayload(),
        },
        {
            preserveScroll: true,
            showProgress: false,
            onFinish: () => {},
            onError: () => {
                navigating.value = false;
            },
            onSuccess: () => {
                router.post(route('onboarding.complete'), {}, {
                    showProgress: false,
                    onSuccess: () => localStorage.removeItem(storageKey),
                    onFinish: () => {
                        navigating.value = false;
                    },
                    onError: () => {
                        navigating.value = false;
                    },
                });
            },
        },
    );
}

function toggleSelection(key, value) {
    const list = [...form[key]];

    form[key] = list.includes(value) ? list.filter((x) => x !== value) : [...list, value];
}

onMounted(() => {
    const raw = localStorage.getItem(storageKey);

    if (!raw) {
        return;
    }

    try {
        const parsed = JSON.parse(raw);

        step.value = Math.max(step.value, Math.min(5, parsed.step ?? 1));

        if (!parsed.form) {
            return;
        }

        const f = parsed.form;

        Object.keys(form).forEach((k) => {
            if (f[k] !== undefined) {
                if (Array.isArray(form[k])) {
                    form[k] = [...(f[k] ?? [])];
                } else {
                    form[k] = f[k];
                }
            }
        });
    } catch {
        localStorage.removeItem(storageKey);
    }
});

function persistDraft() {
    localStorage.setItem(storageKey, JSON.stringify({ step: step.value, form: answersPayload() }));
}

watch(step, persistDraft);
watch(form, persistDraft, { deep: true });
</script>
