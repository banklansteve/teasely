<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({
  layout: AppLayout,
});
</script>

<template>
    <Head title="Teasely" />

    <div class="bg-white text-slate-900">
        <section class="relative isolate min-h-[90vh] overflow-hidden">
            <img
                src="https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1800&q=80"
                alt="A young man and woman holding hands while walking in a colorful garden"
                class="absolute inset-0 h-full w-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-primary-900/85 via-primary-800/70 to-primary-600/55"></div>
            <div class="relative mx-auto flex min-h-[90vh] max-w-7xl items-center px-4 py-28 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <p class="mb-4 inline-flex rounded-full border border-white/30 bg-white/10 px-4 py-1 text-sm font-semibold tracking-wide text-white backdrop-blur">
                        Premium Dating, Real Connections
                    </p>
                    <h1 class="text-4xl font-semibold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Meet people who match your
                        <span class="text-secondary-300">interests</span>,
                        your vibe, and your city.
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-blue-50">
                        Teasely is where attraction meets compatibility. Discover curated matches nearby,
                        start meaningful chats, and enjoy a modern dating experience designed to feel safe,
                        bold, and unforgettable.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <Link
                            href="/register"
                            class="rounded-md bg-secondary px-7 py-3 text-sm font-semibold text-white shadow-lg shadow-secondary-900/30 transition-all duration-200 hover:-translate-y-0.5 hover:bg-secondary-600"
                        >
                            Start Free
                        </Link>
                        <Link
                            href="/login"
                            class="rounded-md border border-white/50 bg-white/10 px-7 py-3 text-sm font-semibold text-white backdrop-blur transition-colors duration-200 hover:bg-white/20"
                        >
                            I Already Have an Account
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-primary-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-100 text-primary-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.964 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-700">Interest-Based Matching</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Connect with people who share your hobbies, lifestyle, and personal energy from day one.
                    </p>
                </div>
                <div class="rounded-2xl border border-primary-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-100 text-secondary-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 01.553-.894L9 2m0 18l6-2m-6 2V2m6 16l5.447-2.724A1 1 0 0021 14.382V3.618a1 1 0 00-.553-.894L15 0m0 18V0m0 0L9 2" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-700">Location Smart</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Find exciting connections close to you, whether in your neighborhood or while traveling.
                    </p>
                </div>
                <div class="rounded-2xl border border-primary-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-700">Premium Feel</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Enjoy a clean, elegant interface that keeps every interaction smooth, private, and confident.
                    </p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-r from-primary-700 via-primary-600 to-primary-500 px-8 py-12 text-center shadow-xl shadow-primary-900/20 sm:px-12">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-100">
                    Ready To Be Seen?
                </p>
                <h2 class="mx-auto mt-3 max-w-3xl text-3xl font-semibold text-white sm:text-4xl">
                    Join Teasely today and start meeting people who truly match your energy.
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-blue-100">
                    Beautiful profiles, real-time chemistry, and meaningful local connections are just one click away.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <Link
                        href="/register"
                        class="rounded-md bg-secondary px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-secondary-900/30 transition-colors duration-200 hover:bg-secondary-600"
                    >
                        Create Account
                    </Link>
                    <Link
                        href="/login"
                        class="rounded-md border border-white/40 bg-white/10 px-8 py-3 text-sm font-semibold text-white transition-colors duration-200 hover:bg-white/20"
                    >
                        Log In
                    </Link>
                </div>
            </div>
        </section>

        <section class="bg-slate-50 py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-primary-600">How It Works</p>
                    <h2 class="mt-3 text-3xl font-semibold text-slate-900 sm:text-4xl">Three simple steps to spark real chemistry</h2>
                </div>
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-primary-600 text-sm font-bold text-white">1</span>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Create Your Profile</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Add photos, interests, and your vibe so Teasely can surface people who actually fit your style.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-secondary text-sm font-bold text-white">2</span>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Discover Nearby Matches</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Swipe through curated profiles based on interests and location, not random noise.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-primary-500 text-sm font-bold text-white">3</span>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Start the Conversation</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Break the ice naturally and move from first hello to real connection with confidence.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-primary-600">Social Proof</p>
                    <h2 class="mt-3 text-3xl font-semibold text-slate-900 sm:text-4xl">People are already finding real chemistry on Teasely</h2>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-center gap-8 text-sm text-slate-500">
                    <span class="font-semibold text-slate-700">120k+ active members</span>
                    <span class="font-semibold text-slate-700">40k+ monthly matches</span>
                    <span class="font-semibold text-slate-700">4.8/5 user rating</span>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm leading-7 text-slate-600">
                            “I met someone who genuinely matched my energy in less than a week. The quality of profiles is next level.”
                        </p>
                        <p class="mt-4 text-sm font-semibold text-slate-900">Amara, 27</p>
                    </article>
                    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm leading-7 text-slate-600">
                            “It feels premium, clean, and safe. I love how location and interests work together naturally.”
                        </p>
                        <p class="mt-4 text-sm font-semibold text-slate-900">Tunde, 31</p>
                    </article>
                    <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm leading-7 text-slate-600">
                            “No noise, no fake vibes. Teasely helped me connect with people I’d actually date in real life.”
                        </p>
                        <p class="mt-4 text-sm font-semibold text-slate-900">Nora, 25</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-primary-100 bg-white px-8 py-14 text-center shadow-lg shadow-primary-900/10 sm:px-12">
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-primary-600">Final Call To Action</p>
                    <h2 class="mx-auto mt-3 max-w-3xl text-3xl font-semibold text-slate-900 sm:text-4xl">
                        Your next connection could be one tap away.
                    </h2>
                    <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                        Create your account to discover high-quality matches around you, or sign in and continue where you left off.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                        <Link
                            href="/register"
                            class="rounded-md bg-secondary px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-secondary-900/25 transition-colors duration-200 hover:bg-secondary-600"
                        >
                            Join Teasely
                        </Link>
                        <Link
                            href="/login"
                            class="rounded-md border border-primary-200 bg-primary-50 px-8 py-3 text-sm font-semibold text-primary-700 transition-colors duration-200 hover:bg-primary-100"
                        >
                            Continue to Login
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>