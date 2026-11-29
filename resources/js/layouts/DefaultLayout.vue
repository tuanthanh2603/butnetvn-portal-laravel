<script setup lang="ts">
import Header from '../components/layout/Header.vue';
import Footer from '../components/layout/Footer.vue';
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <Header />
        <slot />
        <Footer />
    </div>
</template>
