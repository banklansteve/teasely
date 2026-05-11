<template>
    <div class="min-h-[calc(100vh-4.5rem)] bg-gradient-to-b from-slate-50 via-white to-slate-50 px-3 py-8 sm:px-6 sm:py-12">
        <Head title="Your profile" />

        <div class="mx-auto w-full max-w-7xl">
            <div class="mb-8 text-center sm:text-left">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary-600">Private profile</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Your Teasely hub</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                    Everything about your presence — matches, interests, privacy, and account safety — in one calm place.
                </p>
                <p
                    v-if="status"
                    class="mt-4 inline-flex rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-900"
                >
                    {{ status }}
                </p>
            </div>

            <div
                class="sticky top-16 z-20 -mx-1 mb-6 flex gap-1 overflow-x-auto rounded-2xl border border-slate-200/80 bg-white/90 p-1 shadow-sm shadow-slate-200/50 backdrop-blur-md sm:mx-0 sm:flex-wrap sm:justify-center"
                role="tablist"
            >
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    type="button"
                    role="tab"
                    class="inline-flex shrink-0 items-center justify-center rounded-xl px-3 py-2 text-xs font-bold transition sm:flex-1 sm:px-4 sm:text-sm"
                    :class="
                        active === tab.id
                            ? 'bg-gradient-to-br from-primary-600 to-primary-500 text-white shadow-md shadow-primary-500/25'
                            : 'bg-transparent text-slate-600 hover:bg-slate-50'
                    "
                    @click="active = tab.id"
                >
                    {{ tab.label }}
                </button>
            </div>

            <!-- Overview -->
            <section v-show="active === 'overview'" class="space-y-6">
                <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-lg shadow-slate-200/40 sm:p-8">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
                        <div
                            class="mx-auto flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-3xl bg-primary-50 shadow-inner shadow-primary-100 sm:mx-0 sm:h-32 sm:w-32"
                        >
                            <img
                                v-if="page.props.auth?.user?.avatar_url"
                                :src="page.props.auth.user.avatar_url"
                                alt=""
                                class="h-full w-full object-cover"
                            />
                            <span v-else class="text-3xl font-bold text-primary-800">{{ page.props.auth?.user?.initials || 'YO' }}</span>
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-600">
                                {{ privacy.is_hidden ? 'Hidden from discovery' : 'Visible to matches' }}
                            </p>
                            <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ page.props.auth?.user?.full_name }}</h2>
                            <p class="text-sm text-slate-500">@{{ page.props.auth?.user?.username }}</p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2 sm:justify-start">
                                <Link
                                    :href="route('onboarding.index')"
                                    class="rounded-2xl bg-primary-600 px-4 py-2 text-xs font-bold text-white shadow-md shadow-primary-500/30"
                                >
                                    Refine onboarding
                                </Link>
                                <Link
                                    v-if="page.props.auth?.user?.slug"
                                    :href="route('profile.public', { slug: page.props.auth.user.slug })"
                                    class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-800"
                                >
                                    View public profile
                                </Link>
                            </div>
                        </div>
                    </div>

                    <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Intention</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ overview.intention || '—' }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-500">City</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ overview.city || '—' }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Member since</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ overview.joined_at_human || '—' }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Last active</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ overview.last_active_at_human || '—' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-8">
                        <h3 class="text-sm font-bold text-slate-900">Bio</h3>
                        <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed text-slate-600">
                            {{ overview.bio || 'You have not added a bio yet. Share a little warmth in onboarding.' }}
                        </p>
                    </div>

                    <div v-if="overview.preferences && Object.keys(overview.preferences).length" class="mt-8">
                        <h3 class="text-sm font-bold text-slate-900">Match preferences</h3>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600">
                            <li v-if="overview.preferences.min_age != null && overview.preferences.max_age != null">
                                Age focus: {{ overview.preferences.min_age }} — {{ overview.preferences.max_age }}
                            </li>
                            <li v-if="overview.preferences.max_distance_km != null">
                                Distance: up to {{ overview.preferences.max_distance_km }} km
                            </li>
                            <li v-if="overview.preferences.show_me_globally != null">
                                Discoverability: {{ overview.preferences.show_me_globally ? 'Global' : 'Localized' }}
                            </li>
                        </ul>
                    </div>

                    <div v-if="overview.photos?.length" class="mt-8">
                        <h3 class="text-sm font-bold text-slate-900">Approved media</h3>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div
                                v-for="p in overview.photos"
                                :key="p.id"
                                class="overflow-hidden rounded-2xl border border-slate-100 bg-slate-100"
                            >
                                <img v-if="p.type === 'image'" :src="p.url" alt="" class="h-28 w-full object-cover sm:h-32" />
                                <video v-else :src="p.url" class="h-28 w-full object-cover sm:h-32" controls />
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Add media</h3>
                                <p class="mt-1 text-sm text-slate-600">
                                    Upload an image from your device, or paste an image/video URL. Media is only shown to people you can message
                                    (matches) — not on the light public card for strangers.
                                </p>
                            </div>
                        </div>

                        <form class="mt-5 space-y-4" @submit.prevent="submitMedia">
                            <div>
                                <label for="media_file" class="block text-sm font-semibold text-slate-700">Upload image</label>
                                <input
                                    id="media_file"
                                    type="file"
                                    accept="image/*"
                                    class="mt-2 block w-full text-sm text-slate-700 file:mr-3 file:rounded-xl file:border-0 file:bg-primary-600 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white"
                                    @change="onMediaFile"
                                />
                                <InputError class="mt-2" :message="mediaForm.errors.file" />
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="text-sm font-semibold text-slate-700">
                                    Media type
                                    <select v-model="mediaForm.media_type" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200">
                                        <option value="image">Image</option>
                                        <option value="video">Video</option>
                                    </select>
                                </label>

                                <label class="text-sm font-semibold text-slate-700">
                                    Primary (profile photo)
                                    <div class="mt-2 flex items-center gap-3">
                                        <input type="checkbox" v-model="mediaForm.is_primary" class="h-4 w-4 rounded border-slate-300 text-primary-600" />
                                        <span class="text-sm text-slate-600">Set as primary</span>
                                    </div>
                                </label>
                            </div>

                            <label class="block text-sm font-semibold text-slate-700">
                                Media URL
                                <TextInput
                                    v-model="mediaForm.secure_url"
                                    class="mt-2 block w-full rounded-2xl"
                                    placeholder="https://example.com/photo.jpg"
                                />
                                <p v-if="mediaForm.errors.secure_url" class="mt-2 text-xs font-semibold text-rose-600">
                                    {{ mediaForm.errors.secure_url }}
                                </p>
                            </label>

                            <label class="block text-sm font-semibold text-slate-700">
                                Thumbnail URL (optional)
                                <TextInput
                                    v-model="mediaForm.thumbnail_url"
                                    class="mt-2 block w-full rounded-2xl"
                                    placeholder="https://example.com/thumb.jpg"
                                />
                            </label>

                            <PrimaryButton type="submit" :disabled="mediaForm.processing || !canSubmitMedia">
                                {{ mediaForm.processing ? 'Saving…' : 'Save media' }}
                            </PrimaryButton>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Matches -->
            <section v-show="active === 'matches'" class="space-y-4">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/50 sm:p-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Your matches</h2>
                            <p class="text-sm text-slate-600">People you are aligned with — open a thread when it feels right.</p>
                        </div>
                        <Link
                            :href="route('matches.index')"
                            class="inline-flex justify-center rounded-2xl bg-secondary px-4 py-2 text-xs font-bold text-white shadow-md shadow-secondary/30"
                        >
                            Browse matches
                        </Link>
                    </div>
                    <ul v-if="matches.length" class="mt-6 divide-y divide-slate-100">
                        <li v-for="m in matches" :key="m.id" class="flex flex-wrap items-center gap-4 py-4 first:pt-0">
                            <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-2xl bg-primary-50">
                                <img
                                    v-if="m.user.avatar_url"
                                    :src="m.user.avatar_url"
                                    :alt="m.user.full_name"
                                    class="h-full w-full object-cover"
                                />
                                <span v-else class="text-sm font-bold text-primary-800">{{ m.user.initials }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-slate-900">{{ m.user.full_name }}</p>
                                <p class="truncate text-xs text-slate-500">@{{ m.user.username }} · score {{ Math.round(m.score ?? 0) }}</p>
                            </div>
                            <div class="flex gap-2">
                                <Link
                                    :href="route('profile.public', { slug: m.user.slug })"
                                    class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-800"
                                >
                                    Profile
                                </Link>
                                <button
                                    type="button"
                                    class="rounded-xl bg-primary-600 px-3 py-1.5 text-xs font-bold text-white"
                                    @click="startChat(m.user.id)"
                                >
                                    Message
                                </button>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="mt-6 text-sm text-slate-500">No saved matches yet — discover people from the matches screen.</p>
                </div>
            </section>

            <!-- Interests -->
            <section v-show="active === 'interests'" class="space-y-4">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/50 sm:p-8">
                    <h2 class="text-xl font-bold text-slate-900">Interests</h2>
                    <p class="mt-1 text-sm text-slate-600">Curated during onboarding — adjust anytime to refresh your graph.</p>
                    <div v-if="interests.length" class="mt-6 flex flex-wrap gap-2">
                        <span
                            v-for="i in interests"
                            :key="i.id"
                            class="inline-flex items-center rounded-full border border-primary-100 bg-primary-50/80 px-4 py-1.5 text-xs font-bold text-primary-900"
                        >
                            {{ i.name }}
                            <span v-if="i.category" class="ml-2 text-[10px] font-semibold uppercase tracking-wide text-primary-600">{{ i.category }}</span>
                        </span>
                    </div>
                    <p v-else class="mt-6 text-sm text-slate-500">No interests yet — finish onboarding step two to enrich matches.</p>
                    <Link
                        :href="route('onboarding.index')"
                        class="mt-6 inline-flex rounded-2xl border border-primary-200 px-4 py-2 text-xs font-bold text-primary-800"
                    >
                        Update interests in onboarding
                    </Link>
                </div>
            </section>

            <!-- Contacts -->
            <section v-show="active === 'contacts'" class="space-y-4">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/50 sm:p-8">
                    <h2 class="text-xl font-bold text-slate-900">People you have chatted with</h2>
                    <p class="mt-1 text-sm text-slate-600">A quick runway back into conversations you have already opened.</p>
                    <ul v-if="contacts.length" class="mt-6 divide-y divide-slate-100">
                        <li v-for="c in contacts" :key="c.id" class="flex flex-wrap items-center gap-3 py-3">
                            <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl bg-slate-100">
                                <img v-if="c.avatar_url" :src="c.avatar_url" :alt="c.full_name" class="h-full w-full object-cover" />
                                <span v-else class="text-xs font-bold text-slate-600">{{ c.initials }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-slate-900">{{ c.full_name }}</p>
                                <p class="truncate text-xs text-slate-500">@{{ c.username }}</p>
                            </div>
                            <button
                                type="button"
                                class="rounded-xl bg-primary-600 px-3 py-1.5 text-xs font-bold text-white"
                                @click="startChat(c.id)"
                            >
                                Open chat
                            </button>
                            <Link :href="route('profile.public', { slug: c.slug })" class="text-xs font-bold text-secondary-600 underline">
                                View profile
                            </Link>
                        </li>
                    </ul>
                    <p v-else class="mt-6 text-sm text-slate-500">
                        No inbox threads yet. Say hello when you find someone on your wavelength.
                    </p>
                    <Link
                        :href="route('messages.index')"
                        class="mt-6 inline-flex rounded-2xl bg-primary-600 px-4 py-2 text-xs font-bold text-white shadow-md shadow-primary-500/30"
                    >
                        Go to messages
                    </Link>
                </div>
            </section>

            <!-- Account -->
            <section v-show="active === 'account'" class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8">
                    <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8">
                    <UpdatePasswordForm />
                </div>
            </section>

            <!-- Privacy -->
            <section v-show="active === 'privacy'" class="space-y-4">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8">
                    <h2 class="text-lg font-bold text-slate-900">Privacy settings</h2>
                    <p class="mt-1 text-sm text-slate-600">Control discovery without signing out.</p>
                    <form class="mt-6 space-y-4" @submit.prevent="privacyForm.patch(route('profile.privacy.update'), { showProgress: false })">
                        <div class="space-y-4">
                            <label class="flex cursor-pointer items-start justify-between gap-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4">
                                <span>
                                    <span class="text-sm font-bold text-slate-900">Hide my profile</span>
                                    <span class="mt-1 block text-sm text-slate-600">
                                        When hidden, strangers cannot discover your public page until you toggle this off.
                                    </span>
                                </span>

                                <button
                                    type="button"
                                    role="switch"
                                    :aria-checked="privacyForm.is_hidden"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                                    :class="privacyForm.is_hidden ? 'bg-primary-600' : 'bg-slate-200'"
                                    @click="privacyForm.is_hidden = !privacyForm.is_hidden"
                                >
                                    <span
                                        class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform duration-200"
                                        :class="privacyForm.is_hidden ? 'translate-x-6' : 'translate-x-1'"
                                    />
                                </button>
                            </label>
                            <InputError :message="privacyForm.errors.is_hidden" />

                            <label class="flex cursor-pointer items-start justify-between gap-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4">
                                <span>
                                    <span class="text-sm font-bold text-slate-900">Show online / last seen</span>
                                    <span class="mt-1 block text-sm text-slate-600">
                                        If enabled, people who can view your public card may see your presence badge. Fair exchange: while this is on,
                                        you will not see other people&apos;s online or last-seen badges.
                                    </span>
                                </span>

                                <button
                                    type="button"
                                    role="switch"
                                    :aria-checked="privacyForm.show_online_status"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                                    :class="privacyForm.show_online_status ? 'bg-secondary' : 'bg-slate-200'"
                                    @click="privacyForm.show_online_status = !privacyForm.show_online_status"
                                >
                                    <span
                                        class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform duration-200"
                                        :class="privacyForm.show_online_status ? 'translate-x-6' : 'translate-x-1'"
                                    />
                                </button>
                            </label>
                            <InputError :message="privacyForm.errors.show_online_status" />

                            <PrimaryButton type="submit" :disabled="privacyForm.processing">Save privacy</PrimaryButton>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Danger -->
            <section v-show="active === 'danger'" class="space-y-6 pb-24">
                <div class="rounded-3xl border border-rose-100 bg-rose-50/40 p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-rose-900">Deactivate account</h2>
                    <p class="mt-2 text-sm text-rose-800">
                        Signing out instantly, hiding your profile, and freezing logins until an administrator restores you.
                        This is reversible only through support — use delete below if you want full removal instead.
                    </p>
                    <div class="mt-6 space-y-4 max-w-md">
                        <DangerButton type="button" :disabled="deactivateForm.processing" @click="openDeactivateModal">
                            Deactivate account
                        </DangerButton>
                    </div>

                    <Modal :show="deactivateOpen" @close="closeDeactivateModal">
                        <div class="p-6">
                            <h2 class="text-lg font-bold text-rose-900">Confirm deactivation</h2>
                            <p class="mt-2 text-sm text-rose-800">
                                You will be logged out and your account will be hidden until a trusted administrator restores it.
                                This is reversible only through support.
                            </p>

                            <div class="mt-5">
                                <InputLabel for="deactivate_pw" value="Password" />
                                <TextInput
                                    id="deactivate_pw"
                                    ref="deactivatePasswordInput"
                                    v-model="deactivateForm.password"
                                    type="password"
                                    class="mt-2 block w-full rounded-2xl"
                                    placeholder="Your password"
                                    @keyup.enter="confirmDeactivation"
                                />
                                <InputError class="mt-2" :message="deactivateForm.errors.password" />
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <SecondaryButton type="button" @click="closeDeactivateModal">
                                    Cancel
                                </SecondaryButton>
                                <DangerButton
                                    type="button"
                                    :disabled="deactivateForm.processing"
                                    @click="confirmDeactivation"
                                >
                                    Confirm deactivation
                                </DangerButton>
                            </div>
                        </div>
                    </Modal>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8">
                    <DeleteUserForm />
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { nextTick, ref, watch } from 'vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    mustVerifyEmail: { type: Boolean, default: false },
    status: { type: String, default: null },
    privacy: { type: Object, required: true },
    overview: { type: Object, required: true },
    interests: { type: Array, default: () => [] },
    matches: { type: Array, default: () => [] },
    contacts: { type: Array, default: () => [] },
});

const page = usePage();

const tabs = [
    { id: 'overview', label: 'Overview' },
    { id: 'matches', label: 'Matches' },
    { id: 'interests', label: 'Interests' },
    { id: 'contacts', label: 'Contacts' },
    { id: 'account', label: 'Account' },
    { id: 'privacy', label: 'Privacy' },
    { id: 'danger', label: 'Danger zone' },
];

const active = ref('overview');

function startChat(userId) {
    router.post(route('conversations.store'), { user_id: userId }, { preserveScroll: true, showProgress: false });
}

const privacyForm = useForm({
    is_hidden: !!props.privacy?.is_hidden,
    show_online_status: !!props.privacy?.show_online_status,
});

watch(
    () => props.privacy,
    (p) => {
        privacyForm.is_hidden = !!p?.is_hidden;
        privacyForm.show_online_status = !!p?.show_online_status;
    },
    { immediate: true, deep: true },
);

const deactivateOpen = ref(false);
const deactivatePasswordInput = ref(null);
const deactivateForm = useForm({ password: '' });

function openDeactivateModal() {
    deactivateOpen.value = true;
    deactivateForm.password = '';
    deactivateForm.clearErrors();

    nextTick(() => deactivatePasswordInput.value?.focus());
}

function closeDeactivateModal() {
    deactivateOpen.value = false;
    deactivateForm.password = '';
    deactivateForm.clearErrors();
}

function confirmDeactivation() {
    deactivateForm.post(route('profile.deactivate'), {
        preserveScroll: true,
        showProgress: false,
        onSuccess: () => closeDeactivateModal(),
    });
}

const mediaForm = useForm({
    file: null,
    media_type: 'image',
    secure_url: '',
    thumbnail_url: '',
    provider_public_id: '',
    provider: 'custom',
    is_primary: false,
});

function createProviderPublicId() {
    const rand = Math.floor(Math.random() * 1e9);

    return `custom_${Date.now()}_${rand}`;
}

const canSubmitMedia = computed(() => Boolean(mediaForm.file) || Boolean(mediaForm.secure_url?.toString().trim()));

function onMediaFile(e) {
    const f = e.target.files?.[0];
    mediaForm.file = f || null;
}

function submitMedia() {
    mediaForm.clearErrors();

    if (!canSubmitMedia.value) {
        return;
    }

    const onSuccess = () => {
        mediaForm.reset('secure_url', 'thumbnail_url', 'file');
        mediaForm.is_primary = false;
        mediaForm.media_type = 'image';
        mediaForm.provider = 'custom';
        mediaForm.provider_public_id = '';
        const el = document.getElementById('media_file');
        if (el) {
            el.value = '';
        }
    };

    if (mediaForm.file) {
        mediaForm.post(route('media.store'), {
            preserveScroll: true,
            showProgress: false,
            forceFormData: true,
            onSuccess,
        });

        return;
    }

    mediaForm.provider_public_id = createProviderPublicId();
    mediaForm.provider = 'custom';
    mediaForm.thumbnail_url = mediaForm.thumbnail_url?.toString().trim() ? mediaForm.thumbnail_url : null;

    mediaForm.post(route('media.store'), {
        preserveScroll: true,
        showProgress: false,
        onSuccess,
    });
}
</script>
