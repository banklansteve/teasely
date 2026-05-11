<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import useVuelidate from '@vuelidate/core';
import { minLength, required } from '@vuelidate/validators';

defineOptions({
    layout: AppLayout,
});

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const rules = computed(() => ({
    username: {
        required,
        minLength: minLength(3),
    },
    password: {
        required,
        minLength: minLength(6),
    },
}));

const v$ = useVuelidate(rules, form);

const submit = () => {
    v$.value.$touch();

    if (v$.value.$invalid) {
        return;
    }

    // Temporary endpoint until username auth route is wired.
    form.post('/auth/login-username', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in" />

    <div class="grid min-h-[calc(100vh-4rem)] bg-slate-50 lg:grid-cols-2">
        <section class="relative hidden overflow-hidden bg-gradient-to-br from-primary-800 via-primary-700 to-primary-500 lg:flex">
            <img
                src="https://images.unsplash.com/photo-1516589091380-5d8e87df6999?auto=format&fit=crop&w=1200&q=80"
                alt="Couple walking together in a garden"
                class="absolute inset-0 h-full w-full object-cover opacity-40"
            />
            <div class="relative z-10 flex h-full w-full flex-col justify-between p-12 text-white">
                <div>
                    <p class="inline-flex rounded-full border border-white/30 bg-white/10 px-4 py-1 text-sm font-semibold">
                        Welcome Back to Teasely
                    </p>
                    <h1 class="mt-6 text-4xl font-semibold leading-tight">
                        Continue your journey to meaningful local connections.
                    </h1>
                    <p class="mt-4 max-w-xl text-blue-50">
                        Sign in to discover compatible matches, spark new conversations, and pick up exactly where you left off.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/25 bg-white/10 p-5 backdrop-blur">
                    <p class="text-sm leading-6 text-blue-50">
                        "The experience is clean, premium, and intentional. It feels like dating made smarter."
                    </p>
                    <p class="mt-3 text-sm font-semibold text-white">- Teasely community feedback</p>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:px-12">
            <div class="w-full max-w-lg rounded-3xl border border-primary-100 bg-white p-8 shadow-xl shadow-primary-900/10">
                <h2 class="text-3xl font-semibold text-slate-900">Log in</h2>
                <p class="mt-2 text-sm text-slate-600">Enter your username and password to continue.</p>

                <div v-if="status" class="mt-4 rounded-md bg-green-50 px-3 py-2 text-sm text-green-700">
                    {{ status }}
                </div>

                <form class="mt-6 space-y-5" @submit.prevent="submit">
                    <div>
                        <label for="username" class="text-sm font-medium text-slate-700">Username</label>
                        <input
                            id="username"
                            v-model="form.username"
                            type="text"
                            autocomplete="username"
                            class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 shadow-sm transition focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
                            placeholder="Enter username"
                        />
                        <p v-if="v$.username.$error" class="mt-1 text-sm text-red-600">Username is required (min 3 chars).</p>
                        <p v-if="form.errors.username" class="mt-1 text-sm text-red-600">{{ form.errors.username }}</p>
                    </div>

                    <div>
                        <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="current-password"
                            class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 shadow-sm transition focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
                            placeholder="Enter password"
                        />
                        <p v-if="v$.password.$error" class="mt-1 text-sm text-red-600">Password is required (min 6 chars).</p>
                        <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-slate-600">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="rounded border-slate-300 text-primary-600 focus:ring-primary-400"
                            />
                            Remember me
                        </label>
                        <Link v-if="canResetPassword" :href="route('password.request')" class="font-medium text-primary-600 hover:text-primary-500">
                            Forgot password?
                        </Link>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-xl bg-primary px-5 py-3 text-base font-semibold text-white shadow-lg shadow-primary-900/20 transition hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        Sign In
                    </button>
                </form>

                <div class="my-6 flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <span class="text-xs uppercase tracking-[0.16em] text-slate-400">or</span>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <Link
                    href="/auth/google"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    <span class="text-base">G</span>
                    Continue with Google
                </Link>

                <p class="mt-6 text-sm text-slate-600">
                    New to Teasely?
                    <Link href="/register" class="font-semibold text-secondary hover:text-secondary-700">Create an account</Link>
                </p>
            </div>
        </section>
    </div>
</template>
