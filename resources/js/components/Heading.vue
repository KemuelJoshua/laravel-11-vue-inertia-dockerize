<script setup lang="ts">
import { Button } from './ui/button';
interface Props {
    title: string;
    description?: string;
}

defineProps<Props>();
</script>

<template>
    <div class="mb-8 flex justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight">{{ title }}</h2>
            <p v-if="description" class="text-sm text-muted-foreground">
                {{ description }}
            </p>
        </div>
        <div class="flex items-end">
            <slot/>
        </div>
    </div>
</template>
