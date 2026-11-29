<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowRight, Check, Code2, Globe2, Layers3, LifeBuoy, Monitor, Smartphone, Sparkles } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';
import ecommerceProjectBanner from '../../images/banner1.png';
import carousel2 from '../../images/carousel-2.png';
import carousel3 from '../../images/carousel-3.png';
import carousel4 from '../../images/carousel-4.png';

const carouselSlides = [
    { image: ecommerceProjectBanner, alt: 'Banner minh họa dự án thương mại điện tử Mộc Studio' },
    { image: carousel2, alt: 'Banner phần mềm quản lý thông minh và hiệu quả' },
    { image: carousel3, alt: 'Banner ứng dụng di động kết nối mọi lúc' },
    { image: carousel4, alt: 'Banner giải pháp phần mềm theo yêu cầu' },
];

const activeSlide = ref(0);
let carouselTimer: ReturnType<typeof setInterval> | undefined;

const nextSlide = () => {
    activeSlide.value = (activeSlide.value + 1) % carouselSlides.length;
};

const previousSlide = () => {
    activeSlide.value = (activeSlide.value - 1 + carouselSlides.length) % carouselSlides.length;
};

onMounted(() => {
    carouselTimer = setInterval(nextSlide, 5000);
});

onUnmounted(() => {
    if (carouselTimer) {
        clearInterval(carouselTimer);
    }
});

const products = [
    { name: 'BusNet CRM', category: 'Ứng dụng web', description: 'Quản lý khách hàng, công việc và cơ hội bán hàng trên một nền tảng.', platform: 'Web · Cloud', price: 'Liên hệ', icon: Layers3, tone: 'from-teal-500 to-cyan-400' },
    { name: 'StockFlow', category: 'Phần mềm desktop', description: 'Theo dõi kho, nhập xuất và tồn hàng gọn nhẹ cho đội ngũ của bạn.', platform: 'Windows · macOS', price: 'Liên hệ', icon: Monitor, tone: 'from-violet-500 to-indigo-400' },
    { name: 'QuickDesk', category: 'Tool tiện ích', description: 'Tự động hóa thao tác lặp lại và tiết kiệm thời gian mỗi ngày.', platform: 'Windows', price: 'Liên hệ', icon: Sparkles, tone: 'from-orange-500 to-amber-400' },
    { name: 'FieldMate', category: 'Ứng dụng web', description: 'Điều phối lịch làm việc và cập nhật tiến độ ngay tại hiện trường.', platform: 'Web · Mobile', price: 'Liên hệ', icon: Smartphone, tone: 'from-blue-500 to-sky-400' },
];

const services = [
    { title: 'Thiết kế website', description: 'Website chỉn chu, dễ dùng, hiển thị tốt trên mọi thiết bị và sẵn sàng phát triển.', icon: Globe2 },
    { title: 'Ứng dụng di động', description: 'Ứng dụng iOS và Android được thiết kế theo nhu cầu sử dụng của bạn.', icon: Smartphone },
    { title: 'Phần mềm theo yêu cầu', description: 'Phân tích bài toán và xây dựng công cụ phù hợp với cá nhân hoặc tổ chức của bạn.', icon: Code2 },
    { title: 'Bảo trì và hỗ trợ', description: 'Theo dõi, cập nhật và hỗ trợ kỹ thuật để sản phẩm vận hành ổn định lâu dài.', icon: LifeBuoy },
];

const projects = [
    { name: 'Nền tảng quản lý bán hàng', kind: 'Ứng dụng web · Bán lẻ', tone: 'from-teal-100 via-cyan-50 to-white', mark: '01' },
    { name: 'Ứng dụng điều phối giao nhận', kind: 'Ứng dụng di động · Logistics', tone: 'from-indigo-100 via-violet-50 to-white', mark: '02' },
    { name: 'Cổng thông tin doanh nghiệp', kind: 'Website · Dịch vụ', tone: 'from-orange-100 via-amber-50 to-white', mark: '03' },
];

</script>

<template>

    <Head title="Trang chủ" />
    <main>
        <section
            class="hero-shell relative isolate h-[calc(100dvh-4rem)] max-h-[calc(100dvh-4rem)] overflow-hidden bg-slate-950 text-white lg:h-[calc(100dvh-4.5rem)] lg:max-h-[calc(100dvh-4.5rem)]">
            <div class="hero-grid absolute inset-0 opacity-60" aria-hidden="true" />
            <div class="hero-glow hero-glow-one absolute" aria-hidden="true" />
            <div class="hero-glow hero-glow-two absolute" aria-hidden="true" />
            <div class="hero-orbit hero-orbit-one absolute" aria-hidden="true" />
            <div class="hero-orbit hero-orbit-two absolute" aria-hidden="true" />

            <div
                class="relative z-10 mx-auto flex h-full min-h-0 max-w-7xl flex-col overflow-hidden px-6 py-10 sm:px-8 lg:px-10 lg:py-7">
                <div class="grid min-h-0 flex-1 items-center gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-10">
                    <div class="hero-copy min-h-0 max-w-xl lg:max-w-lg">
                        <p
                            class="mb-4 inline-flex animate-[hero-rise_700ms_ease-out_both] items-center gap-2 rounded-full border border-cyan-300/25 bg-cyan-300/10 px-3 py-1.5 text-xs font-medium text-cyan-100 backdrop-blur">
                            <span class="size-2 animate-pulse rounded-full bg-emerald-300" /> Giải pháp số cho công việc
                            và kinh doanh
                        </p>
                        <h1
                            class="animate-[hero-rise_800ms_120ms_ease-out_both] text-4xl leading-[1.05] font-bold tracking-tight text-white sm:text-5xl lg:text-5xl xl:text-6xl">
                            Thiết kế sản phẩm số<br /><span class="hero-gradient-text">theo đúng nhu cầu của bạn.</span>
                        </h1>
                        <p
                            class="mt-5 max-w-lg animate-[hero-rise_800ms_220ms_ease-out_both] text-base leading-7 text-slate-300 sm:text-lg">
                            BusNetVN đồng hành từ ý tưởng đến vận hành với website, ứng dụng di động, phần mềm theo yêu
                            cầu và dịch vụ bảo trì hỗ trợ lâu dài.</p>
                        <div class="mt-6 flex flex-wrap gap-3 animate-[hero-rise_800ms_320ms_ease-out_both]">
                            <a href="#quote"
                                class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-cyan-400 px-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:-translate-y-1 hover:bg-cyan-300">Liên
                                hệ tư vấn
                                <ArrowRight class="size-4" />
                            </a>
                            <a href="#products"
                                class="inline-flex min-h-11 items-center rounded-xl border border-white/20 bg-white/5 px-4 text-sm font-semibold text-white backdrop-blur transition hover:-translate-y-1 hover:border-cyan-300/50 hover:bg-white/10">Khám
                                phá giải pháp</a>
                        </div>
                        <div
                            class="mt-6 flex flex-wrap gap-x-5 gap-y-2 border-t border-white/10 pt-4 text-xs text-slate-300 animate-[hero-rise_800ms_420ms_ease-out_both] sm:text-sm">
                            <span class="inline-flex items-center gap-2">
                                <Check class="size-4 text-cyan-300" /> Tư vấn theo nhu cầu
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <Check class="size-4 text-cyan-300" /> Đồng hành lâu dài
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <Check class="size-4 text-cyan-300" /> Giải pháp vừa vặn
                            </span>
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-3xl animate-[hero-float_8s_ease-in-out_infinite]">
                        <div
                            class="hero-image-frame relative overflow-hidden rounded-[2rem] border border-cyan-200/20 bg-slate-900/50 p-2 shadow-2xl shadow-cyan-950/60 backdrop-blur-sm">
                            <div class="relative overflow-hidden rounded-[1.5rem]">
                                <img :src="carouselSlides[activeSlide].image" :alt="carouselSlides[activeSlide].alt"
                                    class="block aspect-[1894/830] w-full object-cover" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-tr from-slate-950/25 via-transparent to-cyan-300/10" />
                                <button type="button" aria-label="Ảnh trước"
                                    class="absolute top-1/2 left-3 flex size-9 -translate-y-1/2 items-center justify-center rounded-full bg-slate-950/55 text-white shadow transition hover:bg-cyan-400 hover:text-slate-950"
                                    @click="previousSlide"><span aria-hidden="true"
                                        class="text-xl leading-none">‹</span></button>
                                <button type="button" aria-label="Ảnh tiếp theo"
                                    class="absolute top-1/2 right-3 flex size-9 -translate-y-1/2 items-center justify-center rounded-full bg-slate-950/55 text-white shadow transition hover:bg-cyan-400 hover:text-slate-950"
                                    @click="nextSlide"><span aria-hidden="true"
                                        class="text-xl leading-none">›</span></button>
                                <div
                                    class="absolute bottom-3 left-1/2 flex -translate-x-1/2 gap-1.5 rounded-full bg-slate-950/50 px-2 py-1 backdrop-blur">
                                    <button v-for="(_, index) in carouselSlides" :key="index" type="button"
                                        :aria-label="`Chuyển đến ảnh ${index + 1}`"
                                        :aria-current="activeSlide === index ? 'true' : undefined"
                                        class="size-2 rounded-full bg-white/60 transition aria-[current=true]:w-5 aria-[current=true]:bg-cyan-300"
                                        @click="activeSlide = index" />
                                </div>
                            </div>
                        </div>
                        <div class="project-carousel mt-5 rounded-2xl bg-slate-900/40 p-2 ring-1 ring-white/10 backdrop-blur"
                            aria-label="Carousel hình ảnh dự án">
                            <div class="project-carousel-track">
                                <button v-for="(slide, index) in [...carouselSlides, ...carouselSlides]"
                                    :key="`${slide.image}-${index}`" type="button"
                                    class="project-carousel-card overflow-hidden border-0 p-0"
                                    :aria-label="`Xem ảnh ${index % carouselSlides.length + 1}`"
                                    :aria-hidden="index >= carouselSlides.length"
                                    @click="activeSlide = index % carouselSlides.length"><img :src="slide.image"
                                        :alt="slide.alt"
                                        class="block aspect-[1894/830] w-full object-cover opacity-80 transition hover:scale-105 hover:opacity-100" /></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid shrink-0 grid-cols-2 gap-3 pt-5 lg:grid-cols-4 lg:gap-4" aria-label="Dịch vụ chính">
                    <article v-for="service in services" :key="service.title"
                        class="group rounded-2xl border border-white/10 bg-white/[0.07] p-3 backdrop-blur transition hover:-translate-y-1 hover:border-cyan-300/40 hover:bg-white/[0.12] sm:p-4">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-cyan-300/10 text-cyan-300 transition group-hover:bg-cyan-300 group-hover:text-slate-950">
                                <component :is="service.icon" class="size-5" />
                            </span>
                            <h2 class="text-sm font-semibold leading-5 text-white">{{ service.title }}</h2>
                        </div>
                        <p class="mt-2 hidden text-xs leading-5 text-slate-400 sm:block">{{ service.description }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="products" class="scroll-mt-20 bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-bold tracking-wide text-teal-700 uppercase">Bắt đầu nhanh</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Sản phẩm nổi bật
                        </h2>
                        <p class="mt-3 max-w-2xl text-slate-600">Những công cụ thiết thực cho nhu cầu công việc và sử
                            dụng cá nhân.</p>
                    </div><a href="/san-pham"
                        class="inline-flex min-h-11 items-center gap-2 font-semibold text-teal-700 hover:text-teal-800">Xem
                        tất cả sản phẩm
                        <ArrowRight class="size-4" />
                    </a>
                </div>
                <div class="mt-7 flex flex-wrap gap-2" aria-label="Danh mục sản phẩm"><a
                        v-for="category in ['Ứng dụng web', 'Phần mềm desktop', 'Tool tiện ích']" :key="category"
                        :href="`/san-pham/${category === 'Ứng dụng web' ? 'ung-dung-web' : category === 'Phần mềm desktop' ? 'phan-mem-desktop' : 'tool-tien-ich'}`"
                        class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800">{{
                            category }}</a></div>
                <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                    <article v-for="product in products" :key="product.name"
                        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60">
                        <div class="flex h-40 items-center justify-center bg-gradient-to-br p-6" :class="product.tone">
                            <div
                                class="flex size-20 items-center justify-center rounded-2xl border border-white/50 bg-white/80 text-slate-800 shadow-lg backdrop-blur">
                                <component :is="product.icon" class="size-9" />
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold text-teal-700">{{ product.category }}</p>
                            <h3 class="mt-2 text-lg font-bold text-slate-950">{{ product.name }}</h3>
                            <p class="mt-2 min-h-12 text-sm leading-6 text-slate-600">{{ product.description }}</p>
                            <div
                                class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500">
                                <span>{{ product.platform }}</span><span class="font-semibold text-slate-700">{{
                                    product.price }}</span>
                            </div><a href="/san-pham"
                                class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-teal-700 group-hover:gap-3">Xem
                                chi tiết
                                <ArrowRight class="size-4" />
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="services" class="scroll-mt-20 bg-slate-50 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-bold tracking-wide text-teal-700 uppercase">Từ ý tưởng đến vận hành</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Dịch vụ phát triển
                    </h2>
                    <p class="mt-3 text-slate-600">Đội ngũ đồng hành từ lúc xác định nhu cầu đến khi sản phẩm đi vào sử
                        dụng.</p>
                </div>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article v-for="service in services" :key="service.title"
                        class="rounded-2xl border border-slate-200 bg-white p-6">
                        <div class="flex size-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <component :is="service.icon" class="size-6" />
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-950">{{ service.title }}</h3>
                        <p class="mt-2 min-h-20 text-sm leading-6 text-slate-600">{{ service.description }}</p><a
                            href="#quote"
                            class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-teal-700">Xem dịch vụ
                            <ArrowRight class="size-4" />
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <section id="projects" class="scroll-mt-20 bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-bold tracking-wide text-teal-700 uppercase">Dấu ấn triển khai</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Dự án tiêu biểu
                        </h2>
                    </div>
                    <p class="max-w-lg text-slate-600">Một vài hướng giải pháp chúng tôi có thể cùng bạn xây dựng.</p>
                </div>
                <div class="mt-9 grid gap-5 md:grid-cols-3">
                    <article v-for="project in projects" :key="project.mark"
                        class="overflow-hidden rounded-2xl border border-slate-200">
                        <div class="relative flex h-52 items-center justify-center overflow-hidden bg-gradient-to-br"
                            :class="project.tone">
                            <div
                                class="absolute -right-4 -bottom-14 size-48 rounded-full border-[24px] border-white/40" />
                            <div
                                class="relative w-4/5 rounded-xl border border-white/80 bg-white/80 p-4 shadow-xl backdrop-blur">
                                <div class="flex gap-2">
                                    <div class="h-2 w-1/3 rounded bg-slate-200" />
                                    <div class="h-2 w-1/5 rounded bg-slate-100" />
                                </div>
                                <div class="mt-4 grid grid-cols-3 gap-2">
                                    <div v-for="i in 3" :key="i" class="h-14 rounded-lg bg-white shadow-sm">
                                        <div class="m-2 h-2 w-1/2 rounded bg-teal-200" />
                                        <div class="m-2 h-3/5 rounded bg-slate-100" />
                                    </div>
                                </div>
                            </div><span
                                class="absolute top-4 left-4 rounded-full bg-white/70 px-3 py-1 text-xs font-bold text-slate-600">{{
                                    project.mark }}</span>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold text-teal-700">{{ project.kind }}</p>
                            <h3 class="mt-2 text-lg font-bold text-slate-950">{{ project.name }}</h3>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="pricing" class="scroll-mt-20 bg-slate-50 py-16">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-5 px-6 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                <div>
                    <p class="text-sm font-bold tracking-wide text-teal-700 uppercase">Báo giá minh bạch</p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-950 sm:text-3xl">Mỗi dự án có một quy mô riêng</h2>
                    <p class="mt-2 max-w-2xl text-slate-600">Giá phụ thuộc vào phạm vi, tính năng và nền tảng. Chia sẻ
                        nhu cầu để nhận đề xuất và báo giá phù hợp.</p>
                </div><a href="#quote"
                    class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-lg bg-slate-900 px-5 font-semibold text-white hover:bg-slate-800">Nhận
                    báo giá
                    <ArrowRight class="size-4" />
                </a>
            </div>
        </section>

        <section id="quote" class="scroll-mt-20 bg-slate-950 py-20 text-white sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8">
                <div>
                    <p class="text-sm font-bold tracking-wide text-teal-300 uppercase">Bạn đang có ý tưởng?</p>
                    <h2 class="mt-3 text-3xl leading-tight font-bold tracking-tight sm:text-4xl">Cùng biến nhu cầu của
                        bạn thành giải pháp.</h2>
                    <p class="mt-4 leading-7 text-slate-300">Cho chúng tôi biết bạn cần xây dựng website, ứng dụng hay
                        phần mềm gì. BusNetVN sẽ liên hệ để trao đổi và gửi báo giá phù hợp.</p>
                    <div class="mt-7 space-y-3 text-sm text-slate-300">
                        <p class="flex items-center gap-2">
                            <Check class="size-4 text-teal-300" /> Trao đổi cùng đội ngũ kỹ thuật
                        </p>
                        <p class="flex items-center gap-2">
                            <Check class="size-4 text-teal-300" /> Phạm vi và chi phí rõ ràng
                        </p>
                    </div>
                </div>
                <form action="mailto:hello@busnet.vn" method="post" enctype="text/plain"
                    class="grid gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-5 sm:grid-cols-2 sm:p-7">
                    <label class="grid gap-2 text-sm font-medium text-slate-200">Loại dự án<select name="project_type"
                            required class="min-h-11 rounded-lg border border-white/15 bg-slate-900 px-3 text-white">
                            <option value="">Chọn loại dự án</option>
                            <option>Thiết kế website</option>
                            <option>Ứng dụng di động</option>
                            <option>Phần mềm theo yêu cầu</option>
                            <option>Bảo trì và hỗ trợ</option>
                            <option>Khác</option>
                        </select></label><label class="grid gap-2 text-sm font-medium text-slate-200">Họ tên<input
                            name="name" required autocomplete="name" placeholder="Tên của bạn"
                            class="min-h-11 rounded-lg border border-white/15 bg-slate-900 px-3 text-white placeholder:text-slate-500" /></label><label
                        class="grid gap-2 text-sm font-medium text-slate-200 sm:col-span-2">Mô tả yêu cầu<textarea
                            name="description" required rows="4" placeholder="Bạn muốn giải quyết bài toán gì?"
                            class="rounded-lg border border-white/15 bg-slate-900 px-3 py-3 text-white placeholder:text-slate-500" /></label><label
                        class="grid gap-2 text-sm font-medium text-slate-200 sm:col-span-2">Email hoặc số điện
                        thoại<input name="contact" required autocomplete="email"
                            placeholder="Cách thuận tiện để liên hệ với bạn"
                            class="min-h-11 rounded-lg border border-white/15 bg-slate-900 px-3 text-white placeholder:text-slate-500" /></label>
                    <div class="sm:col-span-2"><button type="submit"
                            class="inline-flex min-h-12 items-center gap-2 rounded-lg bg-teal-400 px-5 font-semibold text-slate-950 transition hover:bg-teal-300">Gửi
                            yêu cầu
                            <ArrowRight class="size-4" />
                        </button>
                        <p class="mt-3 text-xs text-slate-400">Nút gửi sẽ mở ứng dụng email để gửi yêu cầu đến BusNetVN.
                        </p>
                    </div>
                </form>
            </div>
        </section>
    </main>
</template>
