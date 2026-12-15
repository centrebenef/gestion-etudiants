<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { destroy } from '@/routes/students';
import type { Student } from '@/types';

const props = defineProps<{
    student: Student | null;
    open: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const processing = ref(false);

function confirmDelete(): void {
    if (!props.student) {
        return;
    }

    router.delete(destroy.url({ student: props.student.id }), {
        preserveScroll: true,
        onStart: () => {
            processing.value = true;
        },
        onFinish: () => {
            processing.value = false;
        },
        onSuccess: () => {
            emit('update:open', false);
        },
    });
}
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>Supprimer l'étudiant</DialogTitle>
                <DialogDescription>
                    Voulez-vous vraiment supprimer
                    <span class="font-semibold text-foreground">
                        {{ student?.prenom }} {{ student?.nom }}
                    </span>
                    ? Cette action est irréversible.
                </DialogDescription>
            </DialogHeader>

            <DialogFooter class="gap-2">
                <DialogClose as-child>
                    <Button variant="outline" :disabled="processing">
                        Annuler
                    </Button>
                </DialogClose>
                <Button
                    variant="destructive"
                    :disabled="processing"
                    @click="confirmDelete"
                >
                    <Spinner v-if="processing" />
                    Supprimer définitivement
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
