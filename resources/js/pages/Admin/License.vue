<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { KeyRound, ShieldCheck } from 'lucide-vue-next';

const form = useForm({ license: '' });

function submit() {
    form.post('/admin/license', { preserveScroll: true });
}
</script>

<template>
    <Head title="Xác thực license quản trị" />
    <main class="flex min-h-screen items-center justify-center bg-slate-950 px-5 py-12 text-slate-100">
        <section class="w-full max-w-md rounded-2xl border border-white/10 bg-white/[0.04] p-8 shadow-2xl shadow-black/30">
            <div class="mb-7 flex size-12 items-center justify-center rounded-xl bg-cyan-400/10 text-cyan-300">
                <ShieldCheck aria-hidden="true" class="size-6" />
            </div>
            <p class="text-sm font-semibold text-cyan-300">BUSNETVN ADMIN</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight">Xác thực license</h1>
            <p class="mt-2 text-sm leading-6 text-slate-400">Nhập license hợp lệ để tiếp tục đến khu vực quản trị.</p>

            <form class="mt-7 space-y-4" @submit.prevent="submit">
                <label for="license" class="block text-sm font-medium text-slate-200">License</label>
                <div class="flex items-center gap-3 rounded-lg border border-white/10 bg-slate-900 px-3 focus-within:border-cyan-400">
                    <KeyRound aria-hidden="true" class="size-4 shrink-0 text-slate-500" />
                    <input id="license" v-model="form.license" v-focus autocomplete="off" autofocus required type="password" class="min-h-12 w-full bg-transparent text-sm text-white outline-none placeholder:text-slate-600" placeholder="Nhập license của bạn" />
                </div>
                <p v-if="form.errors.license" role="alert" class="text-sm text-rose-300">{{ form.errors.license }}</p>
                <button type="submit" :disabled="form.processing" class="flex min-h-12 w-full items-center justify-center rounded-lg bg-cyan-400 px-4 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300 disabled:cursor-wait disabled:opacity-60">
                    {{ form.processing ? 'Đang xác thực…' : 'Xác thực và tiếp tục' }}
                </button>
            </form>
            <p class="mt-6 text-center text-xs text-slate-500">Truy cập được bảo vệ bằng license.</p>
        </section>
    </main>
</template>
