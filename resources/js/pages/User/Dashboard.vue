<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

const shortcuts = [
    { title: 'Hồ sơ của tôi', description: 'Xem thông tin tài khoản.', href: '/user/profile' },
    { title: 'Hỗ trợ', description: 'Tìm trợ giúp khi cần.', href: '/user/support' },
];
</script>

<template>
    <Head title="Tài khoản của tôi" />
    <div>
        <p class="text-sm font-medium text-teal-700">Tài khoản</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight">Xin chào!</h1>
        <p class="mt-2 text-slate-600">Quản lý thông tin và các yêu cầu hỗ trợ của bạn.</p>
        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            <Link
                v-for="shortcut in shortcuts"
                :key="shortcut.href"
                :href="shortcut.href"
                class="rounded-xl border border-slate-200 p-5 transition hover:border-teal-300 hover:shadow-sm"
            >
                <h2 class="font-semibold">{{ shortcut.title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ shortcut.description }}</p>
            </Link>
        </div>
    </div>
</template>
