<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const sidebarOpen = ref(false);

const links = computed(() => page.props.admin_links ?? []);
const user = computed(() => page.props.auth?.user ?? null);

function isNavActive(link) {
    if (link.type === 'dashboard') {
        return route().current('admin.dashboard');
    }

    const pathOnly = page.url.split('?')[0] ?? '';
    const expected = `/admin/resources/${link.slug}`;
    return pathOnly.startsWith(expected);
}
</script>

<template>
    <div class="min-h-screen bg-slate-100 text-slate-900">
        <div class="border-b border-slate-200 bg-white shadow-sm lg:hidden">
            <div class="flex items-center justify-between px-4 py-3">
                <button
                    type="button"
                    class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700"
                    @click="sidebarOpen = true"
                    aria-label="Open admin menu"
                >
                    ☰ Menu
                </button>
                <Link href="/" class="text-sm font-semibold text-primary-700"> Exit </Link>
            </div>
        </div>

        <Transition
            enter-active-class="transition-opacity duration-200 ease-out"
            leave-active-class="transition-opacity duration-150 ease-in"
            enter-from-class="opacity-0"
            leave-to-class="opacity-0"
        >
            <button
                v-if="sidebarOpen"
                type="button"
                class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden"
                tabindex="-1"
                aria-hidden="true"
                @click="sidebarOpen = false"
            ></button>
        </Transition>

        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-[min(280px,80vw)] -translate-x-full flex-col bg-gradient-to-b from-primary-950 to-primary-900 text-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0 shadow-2xl lg:shadow-none' : ''"
            aria-label="Admin navigation"
        >
            <div class="flex items-center justify-between border-b border-white/15 px-4 py-5">
                <div>
                    <p class="text-xs uppercase tracking-[0.28em] text-blue-100">Admin</p>
                    <p class="text-xl font-semibold">Teasely</p>
                </div>
                <button type="button" class="rounded-lg p-2 text-white/80 lg:hidden" @click="sidebarOpen = false" aria-label="Close menu">
                    ✕
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <Link
                    v-for="item in links"
                    :key="item.href"
                    :href="item.href"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold tracking-tight hover:bg-white/10"
                    :class="isNavActive(item) ? 'bg-secondary/95 text-white' : ''"
                    @click="sidebarOpen = false"
                >
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/15 text-xs">{{ item.label.slice(0, 1) }}</span>
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div v-if="user" class="border-t border-white/10 px-4 py-4">
                <p class="truncate text-xs text-blue-100">Signed in as</p>
                <p class="truncate text-sm font-semibold">{{ user.full_name || user.username }}</p>
                <Link :href="route('logout')" method="post" as="button" class="mt-3 w-full rounded-xl bg-white px-4 py-2 text-sm font-semibold text-primary-900">
                    Log Out
                </Link>
            </div>
        </aside>

        <main class="min-h-screen lg:ml-[min(280px,80vw)]">
            <div class="mx-auto max-w-[1400px] px-4 py-10 sm:px-6 lg:py-14">
                <slot />
            </div>
        </main>
    </div>
</template>
