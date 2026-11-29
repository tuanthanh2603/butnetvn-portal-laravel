<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Check, ChevronDown, Mail } from 'lucide-vue-next';
import { AccordionContent, AccordionItem, AccordionRoot, AccordionTrigger, TabsContent, TabsList, TabsRoot, TabsTrigger } from 'reka-ui';
import type { Component } from 'vue';

interface ProductItem {
    name: string;
    description: string;
    platform: string;
    features: string[];
    icon: Component;
    tone: string;
}

const props = defineProps<{
    eyebrow: string;
    title: string;
    description: string;
    accent: string;
    products: ProductItem[];
    heroIcon: Component;
}>();
</script>

<template>
    <Head :title="props.title" />

    <main :data-accent="props.accent" class="bg-white text-[#10233f]">
        <section aria-labelledby="page-title" class="relative isolate overflow-hidden border-b border-blue-100 bg-gradient-to-br from-white via-[#f6f9ff] to-[#eaf7ff]">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_78%_15%,rgba(45,212,191,0.18),transparent_30%),radial-gradient(circle_at_12%_100%,rgba(59,130,246,0.12),transparent_34%)]" />
            <div class="mx-auto max-w-7xl px-6 pb-16 pt-7 sm:pb-24 lg:px-8">
                <Link href="/" class="inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-[#31517a] transition hover:text-blue-700 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600"><ArrowLeft aria-hidden="true" class="size-4" /> Về trang chủ</Link>
                <div class="mt-12 grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
                    <div>
                        <p class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-teal-800"><span class="size-2 rounded-full bg-teal-500 shadow-[0_0_0_4px_rgba(20,184,166,0.12)]" /> {{ props.eyebrow }}</p>
                        <h1 id="page-title" class="mt-5 max-w-3xl text-4xl font-bold tracking-tight text-[#10233f] sm:text-5xl lg:text-6xl">{{ props.title }}</h1>
                        <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">{{ props.description }}</p>
                        <div class="mt-8 flex flex-wrap gap-3"><a href="#products" class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-[#102a4c] px-5 text-sm font-bold text-white shadow-lg shadow-blue-950/10 transition hover:-translate-y-0.5 hover:bg-[#1c4778] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">Xem sản phẩm <ArrowRight aria-hidden="true" class="size-4" /></a><a href="#quote" class="inline-flex min-h-12 items-center gap-2 rounded-xl border border-blue-200 bg-white/80 px-5 text-sm font-bold text-[#31517a] transition hover:border-blue-400 hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">Trao đổi nhu cầu</a></div>
                    </div>
                    <div aria-hidden="true" class="relative mx-auto w-full max-w-md"><div class="absolute -inset-8 rounded-full bg-cyan-200/35 blur-3xl" /><div class="relative rounded-[2rem] border border-white/80 bg-white/75 p-5 shadow-2xl shadow-blue-900/10 backdrop-blur"><div class="relative flex min-h-72 flex-col justify-between overflow-hidden rounded-3xl border border-blue-100 bg-gradient-to-br from-[#eef7ff] via-white to-[#edfffb] p-7"><div class="absolute -right-14 -top-14 size-48 rounded-full border-[22px] border-cyan-200/50" /><div class="relative grid size-16 place-items-center rounded-2xl bg-[#102a4c] text-cyan-300 shadow-xl shadow-blue-950/20"><component :is="props.heroIcon" class="size-8" /></div><div class="relative"><p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-700">BusNetVN</p><p class="mt-3 text-2xl font-bold leading-tight text-[#10233f]">Giải pháp vừa vặn với quy trình của bạn.</p></div></div></div></div>
                </div>
            </div>
        </section>

        <section id="products" aria-labelledby="products-title" class="scroll-mt-24 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <TabsRoot default-value="products" class="space-y-8">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between"><div><p class="text-sm font-bold uppercase tracking-[0.18em] text-blue-700">BusNetVN products</p><h2 id="products-title" class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Danh mục sản phẩm</h2></div><TabsList class="inline-flex w-fit rounded-2xl border border-blue-100 bg-[#f4f7fc] p-1.5 shadow-sm" aria-label="Các nội dung sản phẩm"><TabsTrigger value="products" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-500 transition data-[state=active]:bg-white data-[state=active]:text-[#102a4c] data-[state=active]:shadow-sm focus-visible:outline-2 focus-visible:outline-blue-600">Sản phẩm</TabsTrigger><TabsTrigger value="features" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-500 transition data-[state=active]:bg-white data-[state=active]:text-[#102a4c] data-[state=active]:shadow-sm focus-visible:outline-2 focus-visible:outline-blue-600">Tính năng</TabsTrigger><TabsTrigger value="process" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-500 transition data-[state=active]:bg-white data-[state=active]:text-[#102a4c] data-[state=active]:shadow-sm focus-visible:outline-2 focus-visible:outline-blue-600">Quy trình</TabsTrigger></TabsList></div>

                    <TabsContent value="products" class="grid gap-5 md:grid-cols-2 lg:gap-6 focus-visible:outline-none">
                        <article v-for="product in props.products" :key="product.name" class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/10"><div aria-hidden="true" class="h-1.5 bg-gradient-to-r" :class="product.tone" /><div class="flex flex-1 flex-col p-6 sm:p-7"><div class="flex items-start justify-between gap-4"><div class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-[#16385f]"><component :is="product.icon" class="size-7" /></div><span class="rounded-full bg-[#f0f5fc] px-3 py-1.5 text-xs font-semibold text-[#31517a]">{{ product.platform }}</span></div><h3 class="mt-6 text-2xl font-bold tracking-tight">{{ product.name }}</h3><p class="mt-3 leading-7 text-slate-600">{{ product.description }}</p><ul class="mt-5 space-y-2.5 text-sm leading-6 text-slate-700"><li v-for="feature in product.features" :key="feature" class="flex items-start gap-2.5"><Check aria-hidden="true" class="mt-1 size-4 shrink-0 text-blue-700" /><span>{{ feature }}</span></li></ul><div class="mt-7 border-t border-slate-100 pt-5"><a href="#quote" class="inline-flex items-center gap-2 rounded-lg text-sm font-bold text-blue-700 transition hover:text-[#102a4c] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">Trao đổi về sản phẩm <span class="sr-only">{{ product.name }}</span><ArrowRight aria-hidden="true" class="size-4 transition-transform group-hover:translate-x-1" /></a></div></div></article>
                    </TabsContent>

                    <TabsContent value="features" class="focus-visible:outline-none"><div class="grid gap-5 lg:grid-cols-[0.8fr_1.2fr]"><div class="rounded-3xl border border-blue-100 bg-gradient-to-br from-[#f3f8ff] to-[#edfffb] p-7 sm:p-9"><p class="text-sm font-bold uppercase tracking-[0.18em] text-teal-700">Điểm nổi bật</p><h3 class="mt-4 text-2xl font-bold leading-tight text-[#10233f]">Tập trung vào giá trị sử dụng thực tế.</h3><p class="mt-4 leading-7 text-slate-600">Mỗi sản phẩm được xây dựng theo quy trình rõ ràng, dễ mở rộng và có đội ngũ đồng hành sau triển khai.</p></div><AccordionRoot type="single" collapsible class="divide-y divide-slate-200 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"><AccordionItem v-for="product in props.products" :key="product.name" :value="product.name" class="px-5 sm:px-7"><AccordionTrigger class="group flex w-full items-center justify-between gap-4 py-5 text-left text-base font-bold text-[#10233f] transition hover:text-blue-700 focus-visible:outline-2 focus-visible:outline-blue-600">{{ product.name }}<ChevronDown class="size-4 shrink-0 transition-transform group-data-[state=open]:rotate-180" /></AccordionTrigger><AccordionContent class="overflow-hidden pb-5 text-sm leading-7 text-slate-600 data-[state=closed]:animate-accordion-up data-[state=open]:animate-accordion-down"><ul class="space-y-2"><li v-for="feature in product.features" :key="feature" class="flex items-start gap-2"><Check class="mt-1 size-4 shrink-0 text-blue-700" /> {{ feature }}</li></ul></AccordionContent></AccordionItem></AccordionRoot></div></TabsContent>

                    <TabsContent value="process" class="focus-visible:outline-none"><div class="grid gap-5 md:grid-cols-3"><article v-for="(step, index) in ['Lắng nghe nhu cầu', 'Thiết kế giải pháp', 'Triển khai và đồng hành']" :key="step" class="rounded-3xl border border-blue-100 bg-gradient-to-br from-white to-[#f3f7ff] p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"><span class="grid size-10 place-items-center rounded-xl bg-[#102a4c] text-sm font-bold text-white">0{{ index + 1 }}</span><h3 class="mt-6 text-lg font-bold text-[#10233f]">{{ step }}</h3><p class="mt-2 text-sm leading-7 text-slate-600">Từng bước được trao đổi minh bạch để sản phẩm bám sát mục tiêu và quy trình của doanh nghiệp.</p></article></div></TabsContent>
                </TabsRoot>
            </div>
        </section>

        <section id="quote" aria-labelledby="quote-title" class="scroll-mt-24 pb-16 sm:pb-24"><div class="mx-auto max-w-7xl px-6 lg:px-8"><div class="flex flex-col items-start gap-5 rounded-3xl border border-blue-100 bg-gradient-to-br from-[#f6f9ff] to-[#eaf2ff] p-6 sm:p-9 lg:flex-row lg:items-center lg:justify-between"><div><h2 id="quote-title" class="text-2xl font-bold tracking-tight sm:text-3xl">Cần tư vấn hoặc phát triển theo yêu cầu?</h2><p class="mt-2 max-w-2xl leading-7 text-slate-600">Trao đổi với BusNetVN về tính năng, thời gian triển khai và chi phí.</p></div><a href="mailto:hello@busnet.vn" class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#102a4c] px-5 text-sm font-bold text-white transition hover:bg-[#1c4778] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600"><Mail aria-hidden="true" class="size-4" /> Liên hệ tư vấn</a></div></div></section>
    </main>
</template>
