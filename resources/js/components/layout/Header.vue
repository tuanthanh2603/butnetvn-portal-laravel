<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import {
    NavigationMenuContent,
    NavigationMenuItem,
    NavigationMenuLink,
    NavigationMenuList,
    NavigationMenuRoot,
    NavigationMenuTrigger,
    Primitive,
} from 'reka-ui';
import LoginDialog from '../dialog/LoginDialog.vue';
import {
    AppWindow,
    ChevronDown,
    CodeXml,
    Headset,
    Menu,
    Monitor,
    PanelsTopLeft,
    ShoppingCart,
    Smartphone,
    UserRound,
    Wrench,
    X,
} from 'lucide-vue-next';

const groups = [
    {
        label: 'Sản phẩm',
        items: [
            { label: 'Ứng dụng web', href: '/san-pham/ung-dung-web', icon: AppWindow },
            { label: 'Phần mềm desktop', href: '/san-pham/phan-mem-desktop', icon: Monitor },
            { label: 'Tool tiện ích', href: '/san-pham/tool-tien-ich', icon: Wrench },
        ],
    },
    {
        label: 'Dịch vụ',
        items: [
            { label: 'Thiết kế website', href: '/dich-vu/thiet-ke-website', icon: PanelsTopLeft },
            { label: 'Ứng dụng di động', href: '/dich-vu/ung-dung-di-dong', icon: Smartphone },
            { label: 'Phần mềm theo yêu cầu', href: '/dich-vu/phan-mem-theo-yeu-cau', icon: CodeXml },
            { label: 'Bảo trì và hỗ trợ', href: '/dich-vu/bao-tri-ho-tro', icon: Headset },
        ],
    },
];

const mobileDialog = ref<HTMLDialogElement | null>(null);
const loginDialog = ref<InstanceType<typeof LoginDialog> | null>(null);
const isMenuOpen = ref(false);
const isHeroActive = ref(false);
let desktopQuery: MediaQueryList | undefined;

const headerItemClass = computed(() =>
    isHeroActive.value
        ? 'inline-flex min-h-11 min-w-11 items-center justify-center gap-2 rounded-md px-2 whitespace-nowrap text-slate-100 hover:bg-white/10 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300'
        : 'inline-flex min-h-11 min-w-11 items-center justify-center gap-2 rounded-md px-2 whitespace-nowrap text-slate-800 hover:bg-slate-100 hover:text-teal-700 focus-visible:outline-2 focus-visible:outline-teal-700',
);

const menuLinkClass = computed(() =>
    isHeroActive.value
        ? 'flex min-h-11 items-center gap-2 rounded-md px-3 text-slate-100 hover:bg-white/10 hover:text-cyan-300 focus-visible:outline-2 focus-visible:outline-cyan-300'
        : 'flex min-h-11 items-center gap-2 rounded-md px-3 text-slate-800 hover:bg-slate-100 hover:text-teal-700 focus-visible:outline-2 focus-visible:outline-teal-700',
);

const updateHeaderTheme = () => {
    const hero = document.querySelector<HTMLElement>('.hero-shell');

    if (!hero) {
        isHeroActive.value = false;
        return;
    }

    const headerHeight = document.querySelector('header')?.getBoundingClientRect().height ?? 0;
    const heroBottom = hero.getBoundingClientRect().bottom + window.scrollY;
    isHeroActive.value = window.scrollY < heroBottom - headerHeight - 8;
};

function openMobileMenu() {
    const dialog = mobileDialog.value;

    if (dialog && !dialog.open) {
        dialog.showModal();
        isMenuOpen.value = true;
    }
}

function openLoginDialog() {
    loginDialog.value?.open();
}

function closeMobileMenu() {
    mobileDialog.value?.close();
}

function onDesktopChange(event: MediaQueryListEvent) {
    if (event.matches) {
        closeMobileMenu();
    }
}

onMounted(() => {
    desktopQuery = window.matchMedia('(min-width: 64rem)');
    desktopQuery.addEventListener('change', onDesktopChange);
    updateHeaderTheme();
    window.addEventListener('scroll', updateHeaderTheme, { passive: true });
    window.addEventListener('resize', updateHeaderTheme);
});

onUnmounted(() => {
    desktopQuery?.removeEventListener('change', onDesktopChange);
    window.removeEventListener('scroll', updateHeaderTheme);
    window.removeEventListener('resize', updateHeaderTheme);
});
</script>

<template>
    <header :class="['sticky top-0 z-50 border-b backdrop-blur transition-colors duration-300', isHeroActive ? 'border-cyan-200/15 bg-[#06172d]/95 text-white shadow-lg shadow-slate-950/20' : 'border-slate-200 bg-white/95 text-slate-900 shadow-sm']">
        <div
            class="mx-auto grid min-h-16 max-w-7xl grid-cols-[minmax(0,1fr)_auto]
                   items-center px-4 text-sm font-medium sm:px-8
                   lg:min-h-18 lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] lg:gap-6"
        >
            <Link href="/" aria-label="BusNetVN – Trang chủ" class="justify-self-start">
                <img
                    src="/images/logo.png"
                    alt="BusNetVN"
                    :class="['h-auto w-28 max-w-full transition duration-300 sm:w-40', isHeroActive ? 'brightness-0 invert' : '']"
                />
            </Link>

            <NavigationMenuRoot aria-label="Điều hướng chính" class="relative hidden lg:block">
                <NavigationMenuList class="flex items-center gap-3">
                    <NavigationMenuItem>
                        <NavigationMenuLink as-child>
                            <Link href="/" :class="headerItemClass">Trang chủ</Link>
                        </NavigationMenuLink>
                    </NavigationMenuItem>

                    <NavigationMenuItem v-for="group in groups" :key="group.label" class="relative">
                        <NavigationMenuTrigger :class="headerItemClass" class="group cursor-pointer">
                            {{ group.label }}
                            <ChevronDown aria-hidden="true" class="size-4 transition-transform group-data-[state=open]:rotate-180" />
                        </NavigationMenuTrigger>
                        <NavigationMenuContent
                            :class="['absolute start-0 top-full z-10 mt-1 w-64 rounded-lg border p-1.5 shadow-xl transition-colors duration-300', isHeroActive ? 'border-cyan-200/15 bg-[#0b2342] text-white shadow-slate-950/30' : 'border-slate-200 bg-white text-slate-900']"
                        >
                            <ul>
                                <li v-for="item in group.items" :key="item.href">
                                    <NavigationMenuLink as-child>
                                        <Link :href="item.href" :class="menuLinkClass">
                                            <component :is="item.icon" aria-hidden="true" class="size-4 shrink-0" />
                                            {{ item.label }}
                                        </Link>
                                    </NavigationMenuLink>
                                </li>
                            </ul>
                        </NavigationMenuContent>
                    </NavigationMenuItem>

                    <NavigationMenuItem>
                        <NavigationMenuLink as-child>
                            <Link href="/lien-he" :class="headerItemClass">Liên hệ</Link>
                        </NavigationMenuLink>
                    </NavigationMenuItem>
                </NavigationMenuList>
            </NavigationMenuRoot>

            <div class="flex items-center justify-self-end sm:gap-1">
                <Link href="/gio-hang" aria-label="Giỏ hàng" :class="headerItemClass">
                    <ShoppingCart aria-hidden="true" class="size-5" />
                </Link>

                <Primitive as="button" type="button" aria-label="Đăng nhập" :class="[headerItemClass, 'inline-flex shrink-0 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300']" @click="openLoginDialog">
                    <UserRound aria-hidden="true" class="size-5" />
                    <span class="hidden sm:inline">Đăng nhập</span>
                </Primitive>

                <Primitive
                    as="button"
                    type="button"
                    aria-label="Mở menu"
                    aria-controls="mobile-navigation"
                    aria-haspopup="dialog"
                    :aria-expanded="isMenuOpen"
                    :class="[headerItemClass, 'inline-flex shrink-0 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300']"
                    class="lg:hidden"
                    @click="openMobileMenu"
                >
                    <Menu aria-hidden="true" class="size-5" />
                </Primitive>
            </div>
        </div>

        <dialog
            id="mobile-navigation"
            ref="mobileDialog"
            aria-labelledby="mobile-navigation-title"
            class="fixed inset-0 m-0 h-dvh max-h-none w-dvw max-w-none bg-[#06172d] p-0
                   text-white open:flex open:flex-col"
            @close="isMenuOpen = false"
            @click.self="closeMobileMenu"
        >
            <div class="flex shrink-0 items-center justify-between border-b border-cyan-200/15 px-4 py-2">
                <h2 id="mobile-navigation-title" class="text-sm font-semibold">Danh mục</h2>
                <Primitive
                    as="button"
                    type="button"
                    aria-label="Đóng menu"
                    :class="[headerItemClass, 'inline-flex shrink-0 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300']"
                    @click="closeMobileMenu"
                >
                    <X aria-hidden="true" class="size-5" />
                </Primitive>
            </div>

            <nav aria-label="Điều hướng di động" class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-4">
                <Link href="/" :class="menuLinkClass" class="font-semibold" @click="closeMobileMenu">
                    Trang chủ
                </Link>

                <details
                    v-for="group in groups"
                    :key="group.label"
                    name="mobile-navigation-groups"
                    class="group border-t border-white/10"
                >
                    <summary
                        :class="menuLinkClass"
                        class="cursor-pointer list-none justify-between font-semibold [&::-webkit-details-marker]:hidden"
                    >
                        {{ group.label }}
                        <ChevronDown
                            aria-hidden="true"
                            class="size-4 transition-transform group-open:rotate-180"
                        />
                    </summary>

                    <ul class="pb-2 pl-3">
                        <li v-for="item in group.items" :key="item.href">
                            <Link :href="item.href" :class="menuLinkClass" @click="closeMobileMenu">
                                <component :is="item.icon" aria-hidden="true" class="size-4 shrink-0" />
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </details>

                <Link
                    href="/lien-he"
                    :class="menuLinkClass"
                    class="border-t border-white/10 font-semibold"
                    @click="closeMobileMenu"
                >
                    Liên hệ
                </Link>
            </nav>
        </dialog>

        <LoginDialog ref="loginDialog" />
    </header>
</template>
