<script setup lang="ts">
import { computed } from 'vue';
import { avatarTone, initials } from '@/lib/students';
import { cn } from '@/lib/utils';
import type { Student } from '@/types';

const props = withDefaults(
    defineProps<{
        student: Pick<Student, 'prenom' | 'nom'>;
        index?: number;
        class?: string;
    }>(),
    {
        index: 0,
    },
);

const tone = computed(() => avatarTone(props.index));
</script>

<template>
    <div
        :class="
            cn(
                'flex size-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold',
                tone,
                props.class,
            )
        "
    >
        {{ initials(student) }}
    </div>
</template>
