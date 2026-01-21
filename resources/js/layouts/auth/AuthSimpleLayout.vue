<script setup lang="ts">
import AppLogoIcon from '@/components/AppBigLogoIcon.vue';
import { Link } from '@inertiajs/vue3';
import {cn} from "@/lib/utils";

defineProps<{
    title?: string;
    description?: string;
    descriptionClass?: string;
}>();
</script>

<template>
    <div class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10">
        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center">
                    <Link :href="route('home')" class="flex flex-col items-center font-medium">
                        <div class="mb-1 flex h-40 w-40 items-center justify-center rounded-xl">
                            <AppLogoIcon class="fill-current text-[var(--foreground)] dark:text-white" />
                        </div>
                        <span class="sr-only">{{ title }}</span>
                    </Link>
                    <div class="space-y-2 text-center">
                        <h1 class="text-xl font-medium">{{ title }}</h1>
                        <p :class="cn('text-center text-sm text-muted-foreground', descriptionClass)">{{ description }}</p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
