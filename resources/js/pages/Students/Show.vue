<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Cake,
    CalendarDays,
    GraduationCap,
    Hash,
    Mail,
    MapPin,
    Mars,
    Pencil,
    Phone,
    Trash2,
    Venus,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import DeleteStudentDialog from '@/components/DeleteStudentDialog.vue';
import StudentAvatar from '@/components/StudentAvatar.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
    ageFromBirthDate,
    formatDate,
    fullName,
    genderLabel,
} from '@/lib/students';
import { dashboard } from '@/routes';
import { edit, index } from '@/routes/students';
import type { Student } from '@/types';

const props = defineProps<{
    student: Student;
}>();

const deleteOpen = ref(false);

const enrollmentDuration = computed(() => {
    const start = new Date(`${props.student.date_inscription.slice(0, 10)}T00:00:00`);
    const now = new Date();
    const months =
        (now.getFullYear() - start.getFullYear()) * 12 +
        (now.getMonth() - start.getMonth());

    if (months < 1) {
        return "Moins d'un mois";
    }

    if (months < 12) {
        return `${months} mois`;
    }

    const years = Math.floor(months / 12);
    const remainingMonths = months % 12;

    return remainingMonths > 0
        ? `${years} an${years > 1 ? 's' : ''} et ${remainingMonths} mois`
        : `${years} an${years > 1 ? 's' : ''}`;
});

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Étudiants', href: index() },
            { title: 'Fiche étudiant', href: index() },
        ],
    },
});
</script>

<template>
    <Head :title="fullName(student)" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <Link
                :href="index()"
                class="inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Retour à la liste
            </Link>

            <div class="flex flex-wrap items-center gap-2">
                <Button variant="outline" as-child>
                    <Link :href="edit({ student: student.id })">
                        <Pencil class="size-4" />
                        Modifier
                    </Link>
                </Button>
                <Button
                    variant="destructive"
                    @click="deleteOpen = true"
                >
                    <Trash2 class="size-4" />
                    Supprimer
                </Button>
            </div>
        </div>

        <Card class="overflow-hidden pt-0">
            <div
                class="h-28 bg-gradient-to-r from-blue-600/20 via-violet-500/15 to-emerald-500/20"
            />
            <div class="px-6 pb-6">
                <div
                    class="-mt-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"
                >
                    <div class="flex items-end gap-4">
                        <StudentAvatar
                            :student="student"
                            :index="student.id"
                            class="size-20 border-4 border-card text-2xl shadow-sm"
                        />
                        <div class="pb-1">
                            <h1 class="text-2xl font-semibold tracking-tight">
                                {{ fullName(student) }}
                            </h1>
                            <p class="text-sm text-muted-foreground">
                                Étudiant(e) en {{ student.filiere }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pb-1">
                        <Badge variant="secondary" class="gap-1">
                            <Hash class="size-3" />
                            {{ student.matricule }}
                        </Badge>
                        <Badge
                            class="gap-1 border-transparent"
                            :class="
                                student.sexe === 'M'
                                    ? 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300'
                                    : 'bg-rose-100 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300'
                            "
                        >
                            <component
                                :is="student.sexe === 'M' ? Mars : Venus"
                                class="size-3"
                            />
                            {{ genderLabel(student.sexe) }}
                        </Badge>
                    </div>
                </div>
            </div>
        </Card>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle>Informations personnelles</CardTitle>
                </CardHeader>
                <CardContent class="space-y-5">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <Cake class="size-4" />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Date de naissance
                            </p>
                            <p class="text-sm font-medium">
                                {{ formatDate(student.date_naissance) }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ ageFromBirthDate(student.date_naissance) }}
                                ans
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <component
                                :is="student.sexe === 'M' ? Mars : Venus"
                                class="size-4"
                            />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Sexe
                            </p>
                            <p class="text-sm font-medium">
                                {{ genderLabel(student.sexe) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <Mail class="size-4" />
                        </div>
                        <div class="min-w-0">
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Email
                            </p>
                            <a
                                :href="`mailto:${student.email}`"
                                class="block truncate text-sm font-medium hover:underline"
                            >
                                {{ student.email }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <Phone class="size-4" />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Téléphone
                            </p>
                            <a
                                :href="`tel:${student.telephone.replace(/\s/g, '')}`"
                                class="text-sm font-medium hover:underline"
                            >
                                {{ student.telephone }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <MapPin class="size-4" />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Adresse
                            </p>
                            <p class="text-sm font-medium">
                                {{ student.adresse || 'Non renseignée' }}
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Parcours scolaire</CardTitle>
                </CardHeader>
                <CardContent class="space-y-5">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <Hash class="size-4" />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Matricule
                            </p>
                            <p class="text-sm font-medium">
                                {{ student.matricule }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <GraduationCap class="size-4" />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Filière
                            </p>
                            <p class="text-sm font-medium">
                                {{ student.filiere }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                        >
                            <CalendarDays class="size-4" />
                        </div>
                        <div>
                            <p
                                class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                Date d'inscription
                            </p>
                            <p class="text-sm font-medium">
                                {{ formatDate(student.date_inscription) }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                Inscrit(e) depuis {{ enrollmentDuration }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="rounded-lg border border-dashed bg-muted/40 p-4 text-sm text-muted-foreground"
                    >
                        Les informations de cet étudiant peuvent être modifiées à
                        tout moment depuis le bouton
                        <span class="font-medium text-foreground">Modifier</span>.
                    </div>
                </CardContent>
            </Card>
        </div>

        <DeleteStudentDialog v-model:open="deleteOpen" :student="student" />
    </div>
</template>
