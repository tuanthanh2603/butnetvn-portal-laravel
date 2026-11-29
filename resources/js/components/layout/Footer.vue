<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, Facebook, Github, Mail, MapPin, Phone, Send } from 'lucide-vue-next';

const productLinks = [
    { label: 'Ứng dụng web', href: '/san-pham/ung-dung-web' },
    { label: 'Phần mềm desktop', href: '/san-pham/phan-mem-desktop' },
    { label: 'Tool tiện ích', href: '/san-pham/tool-tien-ich' },
];

const serviceLinks = [
    { label: 'Thiết kế website', href: '/dich-vu/thiet-ke-website' },
    { label: 'Ứng dụng di động', href: '/dich-vu/ung-dung-di-dong' },
    { label: 'Phần mềm theo yêu cầu', href: '/dich-vu/phan-mem-theo-yeu-cau' },
    { label: 'Bảo trì & hỗ trợ', href: '/dich-vu/bao-tri-ho-tro' },
];

const companyLinks = [
    { label: 'Về BusNetVN', href: '/ve-chung-toi' },
    { label: 'Dự án tiêu biểu', href: '/du-an' },
    { label: 'Liên hệ', href: '/lien-he' },
];
</script>

<template>
    <footer class="relative overflow-hidden bg-[#06172d] text-slate-300">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_82%_0%,rgba(8,145,178,0.15),transparent_38%)]"></div>

        <div class="relative mx-auto max-w-7xl px-5 pb-7 pt-14 sm:px-8 sm:pt-16 lg:pt-20">
            <div class="grid gap-12 border-b border-white/10 pb-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_0.8fr_0.9fr_0.9fr] lg:gap-10 lg:pb-14">
                <section class="max-w-sm">
                    <Link href="/" aria-label="BusNetVN – Trang chủ" class="inline-flex items-center rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cyan-300">
                        <img src="/images/logo.png" alt="BusNetVN" class="h-auto w-40 brightness-0 invert" />
                    </Link>
                    <p class="mt-5 max-w-xs text-sm leading-6 text-slate-400">
                        Giải pháp phần mềm thiết thực, đồng hành cùng doanh nghiệp trên hành trình phát triển số.
                    </p>

                    <div class="mt-6 space-y-3 text-sm">
                        <a href="mailto:contact@busnetvn.com" class="group inline-flex items-center gap-3 rounded-md text-slate-300 transition hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">
                            <span class="flex size-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-cyan-300"><Mail aria-hidden="true" class="size-4" /></span>
                            contact@busnetvn.com
                        </a>
                        <a href="tel:+84000000000" class="group flex items-center gap-3 rounded-md text-slate-300 transition hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">
                            <span class="flex size-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-cyan-300"><Phone aria-hidden="true" class="size-4" /></span>
                            Liên hệ với chúng tôi
                        </a>
                        <p class="flex items-center gap-3 text-slate-400">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-cyan-300"><MapPin aria-hidden="true" class="size-4" /></span>
                            Việt Nam
                        </p>
                    </div>
                </section>

                <nav aria-label="Sản phẩm">
                    <h2 class="text-sm font-semibold tracking-wide text-white">Sản phẩm</h2>
                    <ul class="mt-5 space-y-3">
                        <li v-for="item in productLinks" :key="item.href">
                            <Link :href="item.href" class="inline-flex min-h-6 items-center text-sm text-slate-400 transition hover:translate-x-0.5 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">{{ item.label }}</Link>
                        </li>
                    </ul>
                </nav>

                <nav aria-label="Dịch vụ">
                    <h2 class="text-sm font-semibold tracking-wide text-white">Dịch vụ</h2>
                    <ul class="mt-5 space-y-3">
                        <li v-for="item in serviceLinks" :key="item.href">
                            <Link :href="item.href" class="inline-flex min-h-6 items-center text-sm text-slate-400 transition hover:translate-x-0.5 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">{{ item.label }}</Link>
                        </li>
                    </ul>
                </nav>

                <div>
                    <nav aria-label="Thông tin công ty">
                        <h2 class="text-sm font-semibold tracking-wide text-white">BusNetVN</h2>
                        <ul class="mt-5 space-y-3">
                            <li v-for="item in companyLinks" :key="item.href">
                                <Link :href="item.href" class="inline-flex min-h-6 items-center text-sm text-slate-400 transition hover:translate-x-0.5 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">{{ item.label }}</Link>
                            </li>
                        </ul>
                    </nav>
                    <Link href="/lien-he" class="mt-6 inline-flex min-h-11 items-center gap-2 rounded-lg bg-cyan-400 px-4 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-200">
                        Bắt đầu dự án <ArrowUpRight aria-hidden="true" class="size-4" />
                    </Link>
                </div>
            </div>

            <div class="flex flex-col gap-5 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ new Date().getFullYear() }} BusNetVN. Bảo lưu mọi quyền.</p>
                <div class="flex items-center gap-3">
                    <a href="https://facebook.com" target="_blank" rel="noreferrer" aria-label="Facebook BusNetVN" class="flex size-10 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-cyan-300/40 hover:bg-cyan-300/10 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">
                        <Facebook aria-hidden="true" class="size-4" />
                    </a>
                    <a href="https://github.com" target="_blank" rel="noreferrer" aria-label="GitHub BusNetVN" class="flex size-10 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-cyan-300/40 hover:bg-cyan-300/10 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">
                        <Github aria-hidden="true" class="size-4" />
                    </a>
                    <Link href="/lien-he" aria-label="Gửi email cho BusNetVN" class="flex size-10 items-center justify-center rounded-lg border border-white/10 text-slate-400 transition hover:border-cyan-300/40 hover:bg-cyan-300/10 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300">
                        <Send aria-hidden="true" class="size-4" />
                    </Link>
                </div>
                <nav aria-label="Chính sách" class="flex flex-wrap gap-x-5 gap-y-2">
                    <Link href="/chinh-sach-bao-mat" class="transition hover:text-white focus-visible:outline-2 focus-visible:outline-cyan-300">Chính sách bảo mật</Link>
                    <Link href="/dieu-khoan-su-dung" class="transition hover:text-white focus-visible:outline-2 focus-visible:outline-cyan-300">Điều khoản sử dụng</Link>
                </nav>
            </div>
        </div>
    </footer>
</template>
