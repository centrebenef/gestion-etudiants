<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import StudentForm from '@/components/StudentForm.vue';
import { Card, CardContent } from '@/components/ui/card';
import { fullName } from '@/lib/students';
import { dashboard } from '@/routes';
import { index, show } from '@/routes/students';
import type { Student } from '@/types';

const props = defineProps<{
    student: Student;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Étudiants', href: index() },
            { title: 'Modifier', href: index() },
        ],
    },
});
</script>

<template>
    <Head :title="`Modifier ${fullName(student)}`" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="space-y-3">
            <Link
                :href="show({ student: props.student.id })"
                class="inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Retour à la fiche
            </Link>
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">
                    Modifier {{ fullName(student) }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    Mettez à jour les informations de cet étudiant.
                </p>
            </div>
        </div>

        <Card class="max-w-4xl">
            <CardContent>
                <StudentForm
                    :student="student"
                    submit-label="Enregistrer les modifications"
                />
            </CardContent>
        </Card>
    </div>
</template>
