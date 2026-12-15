<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import StudentForm from '@/components/StudentForm.vue';
import { Card, CardContent } from '@/components/ui/card';
import { dashboard } from '@/routes';
import { create, index } from '@/routes/students';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Étudiants', href: index() },
            { title: 'Ajouter', href: create() },
        ],
    },
});

defineProps<{
    suggestedMatricule: string;
}>();
</script>

<template>
    <Head title="Ajouter un étudiant" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="space-y-3">
            <Link
                :href="index()"
                class="inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Retour à la liste
            </Link>
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">
                    Ajouter un étudiant
                </h1>
                <p class="text-sm text-muted-foreground">
                    Renseignez les informations pour inscrire un nouvel
                    étudiant.
                </p>
            </div>
        </div>

        <Card class="max-w-4xl">
            <CardContent>
                <StudentForm
                    :suggested-matricule="suggestedMatricule"
                    submit-label="Ajouter l'étudiant"
                />
            </CardContent>
        </Card>
    </div>
</template>
