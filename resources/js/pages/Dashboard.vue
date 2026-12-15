<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarClock,
    ChevronRight,
    GraduationCap,
    Mars,
    Plus,
    Users,
    Venus,
} from '@lucide/vue';
import { computed } from 'vue';
import StudentAvatar from '@/components/StudentAvatar.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { formatShortDate, fullName, genderLabel } from '@/lib/students';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes';
import { create, index, show } from '@/routes/students';
import type { FiliereCount, Student, StudentStats } from '@/types';

const props = defineProps<{
    stats: StudentStats;
    latestStudents: Student[];
    filieres: FiliereCount[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const todayLabel = computed(() => {
    const label = new Intl.DateTimeFormat('fr-FR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date());

    return label.charAt(0).toUpperCase() + label.slice(1);
});

const statCards = computed(() => [
    {
        label: 'Total étudiants',
        value: props.stats.total,
        hint: 'Tous les étudiants enregistrés',
        icon: Users,
        tone: 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
    },
    {
        label: 'Garçons',
        value: props.stats.garcons,
        hint: 'Effectif masculin',
        icon: Mars,
        tone: 'bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
    },
    {
        label: 'Filles',
        value: props.stats.filles,
        hint: 'Effectif féminin',
        icon: Venus,
        tone: 'bg-rose-100 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300',
    },
    {
        label: 'Inscrits récemment',
        value: props.stats.recent,
        hint: 'Sur les 30 derniers jours',
        icon: CalendarClock,
        tone: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    },
]);

const genderPercentages = computed(() => {
    if (props.stats.total === 0) {
        return { garcons: 0, filles: 0 };
    }

    const garcons = Math.round((props.stats.garcons / props.stats.total) * 100);

    return {
        garcons,
        filles: 100 - garcons,
    };
});

const maxFiliereTotal = computed(() =>
    Math.max(...props.filieres.map((filiere) => filiere.total), 1),
);

function barWidth(total: number): string {
    return `${Math.round((total / maxFiliereTotal.value) * 100)}%`;
}
</script>

<template>
    <Head title="Tableau de bord" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <p class="text-sm font-medium text-muted-foreground">
                    {{ todayLabel }}
                </p>
                <h1 class="text-2xl font-semibold tracking-tight">
                    Tableau de bord
                </h1>
                <p class="text-sm text-muted-foreground">
                    Vue d'ensemble de la gestion des étudiants.
                </p>
            </div>

            <Button as-child class="w-full sm:w-auto">
                <Link :href="create()">
                    <Plus class="size-4" />
                    Nouvel étudiant
                </Link>
            </Button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <Card
                v-for="card in statCards"
                :key="card.label"
                class="gap-0 py-0"
            >
                <CardContent class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            {{ card.label }}
                        </p>
                        <p
                            class="mt-2 text-3xl font-semibold tracking-tight tabular-nums"
                        >
                            {{ card.value }}
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ card.hint }}
                        </p>
                    </div>
                    <div
                        :class="
                            cn(
                                'flex size-11 shrink-0 items-center justify-center rounded-xl',
                                card.tone,
                            )
                        "
                    >
                        <component :is="card.icon" class="size-5" />
                    </div>
                </CardContent>
            </Card>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <Card class="gap-0 py-0 lg:col-span-2">
                <CardHeader
                    class="flex flex-col items-start justify-between gap-3 border-b py-5 sm:flex-row sm:items-center"
                >
                    <div>
                        <CardTitle>Derniers étudiants inscrits</CardTitle>
                        <p class="mt-1 text-sm text-muted-foreground">
                            Les inscriptions les plus récentes.
                        </p>
                    </div>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="index()">
                            Voir tout
                            <ArrowRight class="size-4" />
                        </Link>
                    </Button>
                </CardHeader>

                <div
                    v-if="latestStudents.length === 0"
                    class="flex flex-col items-center justify-center gap-3 px-6 py-16 text-center"
                >
                    <div
                        class="flex size-14 items-center justify-center rounded-full bg-muted text-muted-foreground"
                    >
                        <GraduationCap class="size-7" />
                    </div>
                    <div class="space-y-1">
                        <p class="font-semibold">
                            Aucun étudiant pour le moment
                        </p>
                        <p class="text-sm text-muted-foreground">
                            Ajoutez votre premier étudiant pour démarrer.
                        </p>
                    </div>
                    <Button as-child>
                        <Link :href="create()">
                            <Plus class="size-4" />
                            Ajouter un étudiant
                        </Link>
                    </Button>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead
                            class="border-b bg-muted/40 text-left text-xs font-medium tracking-wide text-muted-foreground uppercase"
                        >
                            <tr>
                                <th class="px-6 py-3">Étudiant</th>
                                <th class="px-4 py-3">Filière</th>
                                <th
                                    class="hidden px-4 py-3 text-right sm:table-cell"
                                >
                                    Inscription
                                </th>
                                <th class="px-4 py-3" />
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr
                                v-for="(student, position) in latestStudents"
                                :key="student.id"
                                class="transition-colors hover:bg-muted/40"
                            >
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <StudentAvatar
                                            :student="student"
                                            :index="position"
                                        />
                                        <div class="min-w-0">
                                            <Link
                                                :href="
                                                    show({
                                                        student: student.id,
                                                    })
                                                "
                                                class="font-medium whitespace-nowrap hover:underline"
                                            >
                                                {{ fullName(student) }}
                                            </Link>
                                            <p
                                                class="text-xs text-muted-foreground"
                                            >
                                                {{ student.matricule }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <Badge variant="secondary">
                                        {{ student.filiere }}
                                    </Badge>
                                </td>
                                <td
                                    class="hidden px-4 py-3.5 text-right text-muted-foreground sm:table-cell"
                                >
                                    {{
                                        formatShortDate(
                                            student.date_inscription,
                                        )
                                    }}
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                        title="Voir la fiche"
                                    >
                                        <Link
                                            :href="
                                                show({ student: student.id })
                                            "
                                        >
                                            <ChevronRight class="size-4" />
                                            <span class="sr-only">
                                                Voir {{ fullName(student) }}
                                            </span>
                                        </Link>
                                    </Button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>

            <div class="space-y-6">
                <Card class="gap-0 py-0">
                    <CardHeader class="border-b py-5">
                        <CardTitle>Répartition par sexe</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4 p-5">
                        <div
                            class="flex h-3 overflow-hidden rounded-full bg-muted"
                        >
                            <div
                                class="h-full bg-sky-500 transition-all"
                                :style="{
                                    width: `${genderPercentages.garcons}%`,
                                }"
                            />
                            <div
                                class="h-full bg-rose-400 transition-all"
                                :style="{
                                    width: `${genderPercentages.filles}%`,
                                }"
                            />
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-lg border bg-muted/30 p-3">
                                <div
                                    class="flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                                >
                                    <Mars class="size-3.5 text-sky-600" />
                                    {{ genderLabel('M') }}
                                </div>
                                <p class="mt-1 text-xl font-semibold">
                                    {{ stats.garcons }}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{ genderPercentages.garcons }} %
                                </p>
                            </div>
                            <div class="rounded-lg border bg-muted/30 p-3">
                                <div
                                    class="flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                                >
                                    <Venus class="size-3.5 text-rose-500" />
                                    {{ genderLabel('F') }}
                                </div>
                                <p class="mt-1 text-xl font-semibold">
                                    {{ stats.filles }}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{ genderPercentages.filles }} %
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card class="gap-0 py-0">
                    <CardHeader class="border-b py-5">
                        <CardTitle>Filières les plus représentées</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4 p-5">
                        <div
                            v-if="filieres.length === 0"
                            class="text-sm text-muted-foreground"
                        >
                            Aucune donnée disponible.
                        </div>

                        <div
                            v-for="filiere in filieres"
                            :key="filiere.filiere"
                            class="space-y-1.5"
                        >
                            <div
                                class="flex items-center justify-between gap-3 text-sm"
                            >
                                <span class="truncate font-medium">
                                    {{ filiere.filiere }}
                                </span>
                                <span
                                    class="shrink-0 text-muted-foreground tabular-nums"
                                >
                                    {{ filiere.total }}
                                </span>
                            </div>
                            <div
                                class="h-2 overflow-hidden rounded-full bg-muted"
                            >
                                <div
                                    class="h-full rounded-full bg-primary/70"
                                    :style="{ width: barWidth(filiere.total) }"
                                />
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </div>
</template>
