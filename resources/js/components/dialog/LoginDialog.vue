<script setup lang="ts">
import { ref } from 'vue';
import {
    DialogContent,
    DialogDescription,
    DialogOverlay,
    DialogPortal,
    DialogRoot,
    DialogTitle,
    FieldControl,
    FieldError,
    FieldLabel,
    FieldRoot,
    FormRoot,
    Primitive,
    SwitchRoot,
    SwitchThumb,
} from 'reka-ui';

const isOpen = ref(false);
const csrfToken = ref('');
const rememberMe = ref(false);

function open() {
    csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    isOpen.value = true;
}

function close() {
    isOpen.value = false;
}

defineExpose({ open });
</script>

<template>
    <DialogRoot v-model:open="isOpen">
        <DialogPortal>
            <DialogOverlay class="fixed inset-0 z-50 bg-slate-950/50" />
            <DialogContent
                class="fixed left-1/2 top-1/2 z-50 w-[min(92vw,28rem)] -translate-x-1/2 -translate-y-1/2
                       rounded-2xl border border-slate-200 bg-white p-5 text-slate-900 shadow-2xl sm:p-6"
            >
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div>
                        <DialogTitle class="text-xl font-bold">Đăng nhập</DialogTitle>
                        <DialogDescription class="mt-1 text-sm text-slate-600">
                            Chào mừng bạn quay trở lại BusNetVN.
                        </DialogDescription>
                    </div>
                    <Primitive
                        as="button"
                        type="button"
                        aria-label="Đóng đăng nhập"
                        class="inline-flex size-11 shrink-0 items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-slate-100 hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2"
                        @click="close"
                    >
                        <span aria-hidden="true" class="text-xl leading-none">×</span>
                    </Primitive>
                </div>

                <FormRoot action="/dang-nhap" method="post" class="space-y-4">
                    <Primitive as="input" type="hidden" name="_token" :value="csrfToken" />
                    <Primitive v-if="rememberMe" as="input" type="hidden" name="remember" value="1" />
                    <FieldRoot name="email" :validate-on-blur="false">
                        <div>
                            <FieldLabel class="mb-1.5 block text-sm font-medium">Email</FieldLabel>
                            <FieldControl
                                type="email"
                                autocomplete="email"
                                required
                                class="min-h-11 w-full rounded-lg border border-slate-300 px-3 outline-none transition
                                       focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20"
                                placeholder="Nhập email"
                            />
                            <FieldError class="mt-1 block text-sm text-red-600" />
                        </div>
                    </FieldRoot>
                    <FieldRoot name="password">
                        <div>
                            <FieldLabel class="mb-1.5 block text-sm font-medium">Mật khẩu</FieldLabel>
                            <FieldControl
                                type="password"
                                autocomplete="current-password"
                                required
                                class="min-h-11 w-full rounded-lg border border-slate-300 px-3 outline-none transition
                                       focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20"
                                placeholder="Nhập mật khẩu"
                            />
                            <FieldError class="mt-1 block text-sm text-red-600" />
                        </div>
                    </FieldRoot>
                 
                    <Primitive
                        as="button"
                        type="submit"
                        class="inline-flex h-11 w-full shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
                    >
                        Đăng nhập
                    </Primitive>
                </FormRoot>

                <div class="my-5 flex items-center gap-3 text-xs text-slate-500">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span>hoặc</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <Primitive
                    as="a"
                    href="/auth/google"
                    class="inline-flex h-11 w-full shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:ring-offset-2"
                >
                    <span aria-hidden="true" class="text-base font-bold">G</span>
                    Đăng nhập bằng Google
                </Primitive>
            </DialogContent>
        </DialogPortal>
    </DialogRoot>
</template>

