<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Hỗ trợ" />
    <div>
        <p class="text-sm font-medium text-teal-700">Tài khoản</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight">Hỗ trợ</h1>
        <section class="mt-6 rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold">Bạn cần trợ giúp?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Liên hệ đội ngũ BusNetVN qua email để được hỗ trợ.</p>
            <a href="mailto:hello@busnet.vn" class="mt-4 inline-flex min-h-11 items-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white hover:bg-teal-800">
                Gửi email hỗ trợ
            </a>
        </section>
    </div>
</template>
