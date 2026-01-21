<script setup lang="ts">
import type {HTMLAttributes} from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <img src="https://dashboard.neotebet.de/images/neo.png" :class="className" alt="Big Logo" v-bind="$attrs">
</template>
