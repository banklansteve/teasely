<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PremiumFooter from '@/Components/PremiumFooter.vue';

const page = usePage();
const isMobileMenuOpen = ref(false);
const isAtTop = ref(true);
const hasMounted = ref(false);

const user = computed(() => page.props.auth?.user ?? null);
const role = computed(() => user.value?.role ?? null);
const roleId = computed(() => user.value?.role_id ?? null);

const isAdmin = computed(
    () =>
        String(role.value ?? '').toLowerCase() === 'admin' ||
        Number(roleId.value) === 1,
);

const isAuthenticated = computed(() => !!user.value);
const currentPath = computed(() => {
    const rawUrl = page.url || '/';
    return rawUrl.split('?')[0] || '/';
});

const isLandingPage = computed(() => currentPath.value === '/');
const isAuthPage = computed(
    () =>
        currentPath.value === '/login' ||
        currentPath.value === '/register',
);

const guestLinks = [
    { name: 'Home', href: '/' },
    { name: 'Explore', href: '/explore' },
    { name: 'About', href: '/about' },
];

const authLinks = [
    { name: 'Dashboard', href: '/dashboard' },
    { name: 'Matches', href: '/matches' },
    { name: 'Messages', href: '/messages' },
    { name: 'Profile', href: '/profile' },
];

const adminLinks = [
    { name: 'Admin Dashboard', href: '/admin/dashboard' },
    { name: 'Users', href: '/admin/users' },
    { name: 'Reports', href: '/admin/reports' },
];

const navLinks = computed(() => {
    if (!isAuthenticated.value) {
        return guestLinks;
    }

    if (isAdmin.value) {
        return [...authLinks, ...adminLinks];
    }

    return authLinks;
});

const authActionLinks = computed(() => {
    if (!isAuthenticated.value) {
        return [
            { name: 'Log In', href: '/login' },
            { name: 'Sign Up', href: '/register', isCta: true },
        ];
    }

    return [
        { name: 'Log Out', href: '/logout', method: 'post' },
    ];
});

const isTransparentNav = computed(
    () => isLandingPage.value && (!hasMounted.value || isAtTop.value),
);

const navClasses = computed(() => {
    const base =
        'fixed top-0 z-50 w-full border-b transition-all duration-300 ease-out';

    if (isTransparentNav.value) {
        return `${base} border-transparent bg-transparent shadow-none`;
    }

    return `${base} border-primary-100 bg-white/95 shadow-sm backdrop-blur`;
});

const ctaClasses =
    'rounded-md bg-secondary px-4 py-2 text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-600';

const desktopLinkClasses = (isActive) =>
    [
        'rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200',
        isTransparentNav.value
            ? isActive
                ? 'text-white'
                : 'text-white/90 hover:text-white'
            : isActive
              ? 'text-primary-700'
              : 'text-primary-600 hover:text-primary-500',
    ].join(' ');

const desktopActionClass = computed(() =>
    isTransparentNav.value
        ? 'rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-colors duration-200 hover:text-white'
        : 'rounded-md px-3 py-2 text-sm font-medium text-primary-600 transition-colors duration-200 hover:text-primary-500',
);

const brandClass = computed(() =>
    isTransparentNav.value
        ? 'text-xl font-semibold tracking-tight text-white'
        : 'text-xl font-semibold tracking-tight text-primary',
);

const mobileToggleClass = computed(() =>
    isTransparentNav.value
        ? 'inline-flex items-center rounded-md p-2 text-white transition hover:bg-white/15 md:hidden'
        : 'inline-flex items-center rounded-md p-2 text-primary-700 transition hover:bg-primary-50 md:hidden',
);

const handleScroll = () => {
    isAtTop.value = window.scrollY <= 0;
};

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

const closeMobileMenu = () => {
    isMobileMenuOpen.value = false;
};

const isLinkActive = (href) => page.url === href || page.url.startsWith(`${href}/`);

onMounted(() => {
    hasMounted.value = true;
    handleScroll();
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

watch(
    () => page.url,
    () => {
        closeMobileMenu();
        if (isLandingPage.value) {
            isAtTop.value = true;
        }
        handleScroll();
    },
);
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav :class="navClasses">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link
                    href="/"
                    :class="brandClass"
                    @click="closeMobileMenu"
                >
                    Teasely
                </Link>

                <div class="hidden items-center gap-1 md:flex">
                    <Link
                        v-for="item in navLinks"
                        :key="item.name"
                        :href="item.href"
                        :class="desktopLinkClasses(isLinkActive(item.href))"
                    >
                        {{ item.name }}
                    </Link>
                </div>

                <div class="hidden items-center gap-2 md:flex">
                    <template v-for="item in authActionLinks" :key="item.name">
                        <Link
                            v-if="item.isCta"
                            :href="item.href"
                            :class="ctaClasses"
                        >
                            {{ item.name }}
                        </Link>
                        <Link
                            v-else
                            :href="item.href"
                            :method="item.method"
                            as="button"
                            :class="desktopActionClass"
                        >
                            {{ item.name }}
                        </Link>
                    </template>
                </div>

                <button
                    :class="mobileToggleClass"
                    type="button"
                    @click="toggleMobileMenu"
                    :aria-expanded="isMobileMenuOpen"
                    aria-label="Toggle navigation menu"
                >
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            v-if="!isMobileMenuOpen"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                        <path
                            v-else
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>

        </nav>

        <Transition
            enter-active-class="transition-opacity duration-300 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="isMobileMenuOpen"
                class="fixed inset-0 z-40 bg-slate-950/45 md:hidden"
                @click="closeMobileMenu"
            ></div>
        </Transition>

        <Transition
            enter-active-class="transition-transform duration-300 ease-out"
            enter-from-class="translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition-transform duration-200 ease-in"
            leave-from-class="translate-x-0"
            leave-to-class="translate-x-full"
        >
            <aside
                v-if="isMobileMenuOpen"
                class="fixed right-0 top-0 z-50 flex h-full w-3/4 max-w-sm flex-col border-l border-primary-100 bg-white p-6 shadow-2xl md:hidden"
            >
                <div class="mb-4 flex items-center justify-between">
                    <span class="text-lg font-semibold text-primary">Teasely</span>
                    <button
                        type="button"
                        class="rounded-md p-2 text-primary-700 transition hover:bg-primary-50"
                        @click="closeMobileMenu"
                        aria-label="Close navigation menu"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-1">
                    <Link
                        v-for="item in navLinks"
                        :key="`mobile-${item.name}`"
                        :href="item.href"
                        :class="[
                            'block rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200',
                            isLinkActive(item.href)
                                ? 'bg-primary-50 text-primary-700'
                                : 'text-primary-600 hover:bg-primary-50 hover:text-primary-500',
                        ]"
                        @click="closeMobileMenu"
                    >
                        {{ item.name }}
                    </Link>
                </div>

                <div class="mt-5 border-t border-primary-100 pt-4">
                    <template v-for="item in authActionLinks" :key="`mobile-action-${item.name}`">
                        <Link
                            v-if="item.isCta"
                            :href="item.href"
                            class="mb-2 block rounded-md bg-secondary px-3 py-2 text-center text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-600"
                            @click="closeMobileMenu"
                        >
                            {{ item.name }}
                        </Link>
                        <Link
                            v-else
                            :href="item.href"
                            :method="item.method"
                            as="button"
                            class="block w-full rounded-md px-3 py-2 text-left text-sm font-medium text-primary-600 transition-colors duration-200 hover:bg-primary-50 hover:text-primary-500"
                            @click="closeMobileMenu"
                        >
                            {{ item.name }}
                        </Link>
                    </template>
                </div>
            </aside>
        </Transition>

        <main :class="isLandingPage ? '' : 'pt-16'">
            <slot />
        </main>

        <PremiumFooter v-if="!isAuthPage" />
    </div>
</template>
