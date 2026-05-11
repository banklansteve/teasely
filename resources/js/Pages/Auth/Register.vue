<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import useVuelidate from '@vuelidate/core';
import { email, minLength, required, sameAs } from '@vuelidate/validators';

defineOptions({
    layout: AppLayout,
});

const form = useForm({
    first_name: '',
    last_name: '',
    date_of_birth: '',
    postcode: '',
    gender: '',
    email: '',
    username: '',
    password: '',
    password_confirmation: '',
    intention: '',
    hobbies: [],
    interests: [],
});

const currentStep = ref(1);

const hobbyOptions = [
    'Travel',
    'Fitness',
    'Music',
    'Movies',
    'Cooking',
    'Gaming',
];

const interestOptions = [
    'Long-term dating',
    'Casual dating',
    'New friends',
    'Open to exploring',
];

const rules = computed(() => ({
    first_name: { required, minLength: minLength(2) },
    last_name: { required, minLength: minLength(2) },
    date_of_birth: { required },
    postcode: { required, minLength: minLength(3) },
    gender: { required },
    email: { required, email },
    username: { required, minLength: minLength(3) },
    password: { required, minLength: minLength(8) },
    password_confirmation: { required, sameAsPassword: sameAs(form.password) },
    intention: { required },
    interests: { required },
}));

const v$ = useVuelidate(rules, form);

const touchFields = (fields) => {
    fields.forEach((field) => v$.value[field].$touch());
};

const isCurrentStepValid = () => {
    if (currentStep.value === 1) {
        touchFields(['first_name', 'last_name', 'date_of_birth', 'postcode', 'gender']);
        return !v$.value.first_name.$invalid &&
            !v$.value.last_name.$invalid &&
            !v$.value.date_of_birth.$invalid &&
            !v$.value.postcode.$invalid &&
            !v$.value.gender.$invalid;
    }

    if (currentStep.value === 2) {
        touchFields(['email', 'username', 'password', 'password_confirmation']);
        return !v$.value.email.$invalid &&
            !v$.value.username.$invalid &&
            !v$.value.password.$invalid &&
            !v$.value.password_confirmation.$invalid;
    }

    touchFields(['intention', 'interests']);
    return !v$.value.intention.$invalid && !v$.value.interests.$invalid;
};

const nextStep = () => {
    if (!isCurrentStepValid()) {
        return;
    }
    currentStep.value = Math.min(3, currentStep.value + 1);
};

const previousStep = () => {
    currentStep.value = Math.max(1, currentStep.value - 1);
};

const submit = () => {
    if (!isCurrentStepValid()) {
        return;
    }

    // Temporary endpoint while full onboarding backend is being implemented.
    form.post('/onboarding/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Create account" />

    <div class="flex min-h-[calc(100vh-4rem)] items-center justify-center bg-slate-50 px-4 py-8 sm:px-6">
        <div class="w-full overflow-hidden rounded-3xl border border-primary-100 bg-white shadow-xl shadow-primary-900/10 lg:w-2/3 lg:max-w-6xl">
            <div class="grid gap-0 lg:grid-cols-[1.1fr_1fr]">
                <section class="bg-gradient-to-br from-primary-800 via-primary-700 to-primary-500 p-8 text-white sm:p-10">
                    <p class="inline-flex rounded-full border border-white/25 bg-white/10 px-4 py-1 text-sm font-semibold">
                        Join Teasely
                    </p>
                    <h1 class="mt-5 text-3xl font-semibold leading-tight">
                        Create your premium dating profile in minutes.
                    </h1>
                    <p class="mt-3 text-blue-50">
                        Tell us a bit about you, what you are looking for, and we will match you with people who align with your energy.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-center gap-3" :class="currentStep >= 1 ? 'text-white' : 'text-blue-100/80'">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-sm font-semibold">1</span>
                            Personal details
                        </div>
                        <div class="flex items-center gap-3" :class="currentStep >= 2 ? 'text-white' : 'text-blue-100/80'">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-sm font-semibold">2</span>
                            Credentials & security
                        </div>
                        <div class="flex items-center gap-3" :class="currentStep >= 3 ? 'text-white' : 'text-blue-100/80'">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-sm font-semibold">3</span>
                            Intentions & interests
                        </div>
                    </div>
                </section>

                <section class="p-6 sm:p-8">
                    <Transition name="fade" mode="out-in">
                        <div :key="currentStep">
                            <div v-if="currentStep === 1" class="space-y-4">
                                <h2 class="text-2xl font-semibold text-slate-900">Your basic info</h2>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">First name</label>
                                        <input v-model="form.first_name" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                        <p v-if="v$.first_name.$error" class="mt-1 text-sm text-red-600">Enter at least 2 characters.</p>
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Last name</label>
                                        <input v-model="form.last_name" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                        <p v-if="v$.last_name.$error" class="mt-1 text-sm text-red-600">Enter at least 2 characters.</p>
                                    </div>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Date of birth</label>
                                        <input v-model="form.date_of_birth" type="date" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                        <p v-if="v$.date_of_birth.$error" class="mt-1 text-sm text-red-600">Date of birth is required.</p>
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Postcode</label>
                                        <input v-model="form.postcode" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                        <p v-if="v$.postcode.$error" class="mt-1 text-sm text-red-600">Postcode is required.</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Gender</label>
                                    <select v-model="form.gender" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200">
                                        <option disabled value="">Select gender</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Non-binary</option>
                                        <option>Prefer not to say</option>
                                    </select>
                                    <p v-if="v$.gender.$error" class="mt-1 text-sm text-red-600">Please select a gender.</p>
                                </div>
                            </div>

                            <div v-else-if="currentStep === 2" class="space-y-4">
                                <h2 class="text-2xl font-semibold text-slate-900">Credentials setup</h2>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Email address</label>
                                    <input v-model="form.email" type="email" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                    <p v-if="v$.email.$error" class="mt-1 text-sm text-red-600">Please enter a valid email address.</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Username</label>
                                    <input v-model="form.username" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                    <p v-if="v$.username.$error" class="mt-1 text-sm text-red-600">Username must be at least 3 characters.</p>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Password</label>
                                        <input v-model="form.password" type="password" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                        <p v-if="v$.password.$error" class="mt-1 text-sm text-red-600">Use at least 8 characters.</p>
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-slate-700">Confirm password</label>
                                        <input v-model="form.password_confirmation" type="password" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200" />
                                        <p v-if="v$.password_confirmation.$error" class="mt-1 text-sm text-red-600">Passwords must match.</p>
                                    </div>
                                </div>
                                <Link
                                    href="/auth/google"
                                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    <span class="text-base">G</span>
                                    Register with Google
                                </Link>
                            </div>

                            <div v-else class="space-y-4">
                                <h2 class="text-2xl font-semibold text-slate-900">Intentions & interests</h2>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">What are you looking for?</label>
                                    <select v-model="form.intention" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200">
                                        <option disabled value="">Select intention</option>
                                        <option>Serious relationship</option>
                                        <option>Meaningful dating</option>
                                        <option>Casual connection</option>
                                        <option>Open to possibilities</option>
                                    </select>
                                    <p v-if="v$.intention.$error" class="mt-1 text-sm text-red-600">Please choose an intention.</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Hobbies</label>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <label
                                            v-for="hobby in hobbyOptions"
                                            :key="hobby"
                                            class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-primary-200 bg-primary-50 px-3 py-1.5 text-xs font-medium text-primary-700"
                                        >
                                            <input v-model="form.hobbies" type="checkbox" :value="hobby" class="rounded border-primary-300 text-primary-600 focus:ring-primary-400" />
                                            {{ hobby }}
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Interests</label>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <label
                                            v-for="interest in interestOptions"
                                            :key="interest"
                                            class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-secondary-200 bg-secondary-50 px-3 py-1.5 text-xs font-medium text-secondary-700"
                                        >
                                            <input v-model="form.interests" type="checkbox" :value="interest" class="rounded border-secondary-300 text-secondary-600 focus:ring-secondary-400" />
                                            {{ interest }}
                                        </label>
                                    </div>
                                    <p v-if="v$.interests.$error" class="mt-1 text-sm text-red-600">Please choose at least one interest.</p>
                                </div>
                            </div>
                        </div>
                    </Transition>

                    <div class="mt-8 flex items-center justify-between">
                        <button
                            v-if="currentStep > 1"
                            type="button"
                            class="rounded-xl border border-primary-200 bg-white px-5 py-3 text-sm font-semibold text-primary-700 transition hover:bg-primary-50"
                            @click="previousStep"
                        >
                            Back
                        </button>
                        <span v-else class="text-sm text-slate-500">Step 1 of 3</span>

                        <button
                            v-if="currentStep < 3"
                            type="button"
                            class="rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-900/20 transition hover:bg-primary-700"
                            @click="nextStep"
                        >
                            Continue
                        </button>
                        <button
                            v-else
                            type="button"
                            class="rounded-xl bg-secondary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-secondary-900/20 transition hover:bg-secondary-600"
                            :disabled="form.processing"
                            @click="submit"
                        >
                            Create Account
                        </button>
                    </div>

                    <p class="mt-5 text-sm text-slate-600">
                        Already have an account?
                        <Link href="/login" class="font-semibold text-primary-600 hover:text-primary-500">Sign in</Link>
                    </p>
                </section>
            </div>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease, transform 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(8px);
}
</style>
