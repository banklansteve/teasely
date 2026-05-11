<script setup>
import { Link } from '@inertiajs/vue3';

const productLinks = [
    { name: 'How It Works', href: '/how-it-works' },
    { name: 'Pricing', href: '/pricing' },
    { name: 'Success Stories', href: '/stories' },
    { name: 'Safety Center', href: '/safety' },
];

const companyLinks = [
    { name: 'About Teasely', href: '/about' },
    { name: 'Contact Us', href: '/contact' },
    { name: 'Help Center', href: '/help' },
    { name: 'Careers', href: '/careers' },
];

const legalLinks = [
    { name: 'Terms & Policy', href: '/terms-policy' },
    { name: 'Privacy Policy', href: '/privacy' },
    { name: 'Cookie Policy', href: '/cookies' },
    { name: 'Community Guidelines', href: '/guidelines' },
];
</script>

<template>
    <footer class="mt-16 border-t border-primary-100 bg-slate-50 text-slate-700">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 border-b border-primary-100 py-10 md:grid-cols-2 md:items-center">
                <div>
                    <h3 class="text-2xl font-semibold text-primary-700">Teasely</h3>
                    <p class="mt-2 max-w-md text-sm leading-6 text-slate-600">
                        Designed for confident connections, premium conversations, and meaningful local matches.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 md:justify-end">
                    <Link
                        href="/register"
                        class="rounded-md bg-secondary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-600"
                    >
                        Join Free
                    </Link>
                    <Link
                        href="/login"
                        class="rounded-md border border-primary-200 bg-white px-5 py-2.5 text-sm font-semibold text-primary-700 transition-colors duration-200 hover:bg-primary-50"
                    >
                        Sign In
                    </Link>
                </div>
            </div>

            <div class="grid gap-8 border-b border-primary-100 py-10 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-[0.14em] text-primary-600">Product</h4>
                    <ul class="mt-4 space-y-2">
                        <li v-for="item in productLinks" :key="item.name">
                            <Link
                                :href="item.href"
                                class="text-sm text-slate-600 transition-colors duration-200 hover:text-primary-600"
                            >
                                {{ item.name }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-[0.14em] text-primary-600">Company</h4>
                    <ul class="mt-4 space-y-2">
                        <li v-for="item in companyLinks" :key="item.name">
                            <Link
                                :href="item.href"
                                class="text-sm text-slate-600 transition-colors duration-200 hover:text-primary-600"
                            >
                                {{ item.name }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-[0.14em] text-primary-600">Legal</h4>
                    <ul class="mt-4 space-y-2">
                        <li v-for="item in legalLinks" :key="item.name">
                            <Link
                                :href="item.href"
                                class="text-sm text-slate-600 transition-colors duration-200 hover:text-primary-600"
                            >
                                {{ item.name }}
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-3 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ new Date().getFullYear() }} Teasely. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="transition-colors duration-200 hover:text-primary-600">Instagram</a>
                    <a href="#" class="transition-colors duration-200 hover:text-primary-600">X</a>
                    <a href="#" class="transition-colors duration-200 hover:text-primary-600">TikTok</a>
                </div>
            </div>
        </div>
    </footer>
</template>
