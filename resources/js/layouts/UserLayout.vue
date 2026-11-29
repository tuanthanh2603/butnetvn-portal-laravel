<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Headphones, LayoutDashboard, UserRound } from 'lucide-vue-next';
import Header from '../components/layout/Header.vue';

const navigation = [
    { label: 'Tổng quan', href: '/user', icon: LayoutDashboard },
    { label: 'Hồ sơ của tôi', href: '/user/profile', icon: UserRound },
    { label: 'Hỗ trợ', href: '/user/support', icon: Headphones },
];
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <Header />
        <div class="mx-auto max-w-7xl gap-8 px-4 py-6 sm:px-8 md:flex">
            <aside class="mb-6 md:mb-0 md:w-56 md:shrink-0">
                <nav aria-label="Điều hướng tài khoản" class="flex gap-2 overflow-x-auto md:flex-col">
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="flex min-h-11 shrink-0 items-center gap-3 rounded-lg px-3 text-sm text-slate-700 hover:bg-white hover:text-teal-700 md:w-full"
                    >
                        <component :is="item.icon" aria-hidden="true" class="size-4" />
                        {{ item.label }}
                    </Link>
                </nav>
            </aside>
            <main class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white p-5 sm:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
