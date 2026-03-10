<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { SidebarProvider } from '@/components/ui/sidebar';
import type { AppShellVariant } from '@/types';
import { ref ,onMounted } from 'vue';
import LoadingScreen from './loadingscreen/LoadingScreen.vue';

type Props = {
    variant?: AppShellVariant;
};

defineProps<Props>();

const isOpen = usePage().props.sidebarOpen;

const loading = ref(false)

onMounted(() => {
    // Inertia por baixo dos panos
    router.on('start', () => loading.value = true) // Quando começar a navegação → liga o loading
    router.on('finish', () => loading.value = false) // Quando terminar → desliga o loading
})

</script>

<template>
    <!-- Loading global -->
    <LoadingScreen :isLoading="loading" />

    <div v-if="variant === 'header'" class="flex min-h-screen w-full flex-col">
        <slot />
    </div>
    <SidebarProvider v-else :default-open="isOpen">
        <slot />
    </SidebarProvider>
</template>