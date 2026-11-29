<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import type { Auth } from '@/types/auth';

const page = usePage<{ auth: Auth }>();
</script>

<template>
    <Head title="Hồ sơ của tôi" />
    <div>
        <p class="text-sm font-medium text-teal-700">Tài khoản</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight">Hồ sơ của tôi</h1>
        <dl v-if="page.props.auth.user" class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200">
            <div class="grid gap-1 p-4 sm:grid-cols-[10rem_1fr]">
                <dt class="text-sm text-slate-500">Họ tên</dt>
                <dd class="font-medium">{{ page.props.auth.user.name }}</dd>
            </div>
            <div class="grid gap-1 p-4 sm:grid-cols-[10rem_1fr]">
                <dt class="text-sm text-slate-500">Email</dt>
                <dd class="font-medium">{{ page.props.auth.user.email }}</dd>
            </div>
        </dl>
        <p v-else class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            Đăng nhập để xem thông tin hồ sơ.
        </p>
    </div>
</template>
