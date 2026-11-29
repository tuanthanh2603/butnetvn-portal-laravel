<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutDashboard, Package, Settings, Users, KeyRound  } from 'lucide-vue-next';
import {
    NavigationMenuItem,
    NavigationMenuLink,
    NavigationMenuList,
    NavigationMenuRoot,
} from 'reka-ui';

const page = usePage();

const navigation = [
    { label: 'Tổng quan', href: '/admin', icon: LayoutDashboard },
    { label: 'Người dùng', href: '/admin/users', icon: Users },
    { label: 'Sản phẩm', href: '/admin/products', icon: Package },
    { label: 'Cài đặt', href: '/admin/settings', icon: Settings },
    { label: 'License', href: '/admin/general-license', icon: KeyRound }
];

const isActive = (href: string) =>
    page.url === href || (href !== '/admin' && page.url.startsWith(`${href}/`));
</script>

<template>
    <div class="min-h-screen bg-slate-100 text-slate-900 md:flex">
        <aside class="bg-slate-950 text-white md:min-h-screen md:w-64 md:shrink-0">
            <div class="border-b border-white/10 px-5 py-5 text-lg font-bold">BusNetVN Admin</div>
            <NavigationMenuRoot orientation="vertical" aria-label="Điều hướng quản trị" class="p-3">
                <NavigationMenuList class="flex gap-1 overflow-x-auto md:flex-col">
                    <NavigationMenuItem v-for="item in navigation" :key="item.href" class="shrink-0">
                        <NavigationMenuLink as-child>
                            <Link
                                :href="item.href"
                                :aria-current="isActive(item.href) ? 'page' : undefined"
                                :class="[
                                    'flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-300',
                                    isActive(item.href)
                                        ? 'bg-white/10 text-white'
                                        : 'text-slate-300 hover:bg-white/10 hover:text-white',
                                ]"
                            >
                                <component :is="item.icon" aria-hidden="true" class="size-4" />
                                {{ item.label }}
                            </Link>
                        </NavigationMenuLink>
                    </NavigationMenuItem>
                </NavigationMenuList>
            </NavigationMenuRoot>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex min-h-16 items-center justify-between border-b border-slate-200 bg-white px-5">
                <h1 class="font-semibold">Hệ thống quản trị</h1>
                <Link href="/" class="text-sm text-slate-600 hover:text-teal-700">Xem trang chủ</Link>
            </header>
            <main class="p-4 sm:p-6 lg:p-8"><slot /></main>
        </div>
    </div>
</template>
