<script setup lang="ts">
import AuthLayout from '@/layouts/auth/AuthCardLayout.vue';

defineProps<{
    title?: string;
    description?: string;
    descriptionClass?: string;
}>();
</script>

<template>
    <AuthLayout :title="title" :description="description" :descriptionClass="descriptionClass">
        <slot />
    </AuthLayout>
</template>
