<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

const sections = [
    { title: 'Quản lý người dùng', description: 'Xem và quản lý tài khoản người dùng.', href: '/admin/users' },
    { title: 'Quản lý sản phẩm', description: 'Cập nhật danh mục sản phẩm của hệ thống.', href: '/admin/products' },
    { title: 'Cài đặt hệ thống', description: 'Điều chỉnh các tùy chọn chung.', href: '/admin/settings' },
];
</script>

<template>
    <Head title="Tổng quan quản trị" />
    <div>
        <p class="text-sm font-medium text-teal-700">Quản trị</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight">Tổng quan hệ thống</h1>
        <p class="mt-2 text-slate-600">Chọn một khu vực để bắt đầu quản lý.</p>

        <div class="mt-8 grid gap-4 lg:grid-cols-3">
            <Link
                v-for="section in sections"
                :key="section.href"
                :href="section.href"
                class="rounded-xl border border-slate-200 bg-white p-5 transition hover:border-teal-300 hover:shadow-sm"
            >
                <h2 class="font-semibold">{{ section.title }}</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ section.description }}</p>
            </Link>
        </div>
    </div>
</template>
