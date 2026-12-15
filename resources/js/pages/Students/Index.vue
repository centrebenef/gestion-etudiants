<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ChevronLeft,
    ChevronRight,
    Eye,
    GraduationCap,
    Mars,
    Pencil,
    Plus,
    Search,
    Trash2,
    Venus,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import DeleteStudentDialog from '@/components/DeleteStudentDialog.vue';
import StudentAvatar from '@/components/StudentAvatar.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { formatShortDate, fullName, genderLabel } from '@/lib/students';
import { dashboard } from '@/routes';
import { create, edit, index, show } from '@/routes/students';
import type { Paginated, Student } from '@/types';

const props = defineProps<{
    students: Paginated<Student>;
    filters: {
        q: string;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Étudiants', href: index() },
        ],
    },
});

const search = ref(props.filters.q ?? '');
const deleteOpen = ref(false);
const selectedStudent = ref<Student | null>(null);
let searchTimer: ReturnType<typeof setTimeout> | undefined;

watch(search, (value) => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        router.get(
            index.url({ query: { q: value.trim() || undefined } }),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }, 300);
});

onBeforeUnmount(() => {
    clearTimeout(searchTimer);
});

const pageNumbers = computed<(number | null)[]>(() => {
    const total = props.students.last_page;
    const current = props.students.current_page;

    if (total <= 7) {
        return Array.from({ length: total }, (_, index) => index + 1);
    }

    const pages: (number | null)[] = [1];

    if (current > 3) {
        pages.push(null);
    }

    const start = Math.max(2, current - 1);
    const end = Math.min(total - 1, current + 1);

    for (let page = start; page <= end; page++) {
        pages.push(page);
    }

    if (current < total - 2) {
        pages.push(null);
    }

    pages.push(total);

    return pages;
});

function goToPage(page: number): void {
    if (
        page < 1 ||
        page > props.students.last_page ||
        page === props.students.current_page
    ) {
        return;
    }

    router.get(
        index.url({
            query: {
                q: props.filters.q || undefined,
                page,
            },
        }),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
}

function clearSearch(): void {
    search.value = '';
}

function askDelete(student: Student): void {
    selectedStudent.value = student;
    deleteOpen.value = true;
}
</script>

<template>
    <Head title="Étudiants" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Étudiants</h1>
                <p class="text-sm text-muted-foreground">
                    Gérez les inscriptions, les informations et les dossiers des
                    étudiants.
                </p>
            </div>

            <Button as-child class="w-full sm:w-auto">
                <Link :href="create()">
                    <Plus class="size-4" />
                    Ajouter un étudiant
                </Link>
            </Button>
        </div>

        <Card class="gap-0 overflow-hidden py-0">
            <div
                class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="relative w-full sm:max-w-md">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        v-model="search"
                        type="search"
                        placeholder="Rechercher par nom, prénom, matricule ou email..."
                        class="pr-9 pl-9"
                        aria-label="Rechercher un étudiant"
                    />
                    <button
                        v-if="search"
                        type="button"
                        class="absolute top-1/2 right-2 flex size-7 -translate-y-1/2 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                        title="Effacer la recherche"
                        @click="clearSearch"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <p class="text-sm text-muted-foreground">
                    <span class="font-medium text-foreground">
                        {{ students.total }}
                    </span>
                    {{ students.total === 1 ? 'étudiant' : 'étudiants' }}
                    <template v-if="filters.q">
                        pour « {{ filters.q }} »
                    </template>
                </p>
            </div>

            <div
                v-if="students.data.length === 0"
                class="flex flex-col items-center justify-center gap-4 px-6 py-16 text-center"
            >
                <div
                    class="flex size-14 items-center justify-center rounded-full bg-muted text-muted-foreground"
                >
                    <GraduationCap class="size-7" />
                </div>
                <div class="space-y-1">
                    <p class="font-semibold">
                        {{
                            filters.q
                                ? 'Aucun étudiant trouvé'
                                : 'Aucun étudiant enregistré'
                        }}
                    </p>
                    <p class="text-sm text-muted-foreground">
                        {{
                            filters.q
                                ? 'Essayez avec un autre nom, prénom ou matricule.'
                                : 'Commencez par ajouter votre premier étudiant.'
                        }}
                    </p>
                </div>
                <Button v-if="!filters.q" as-child>
                    <Link :href="create()">
                        <Plus class="size-4" />
                        Ajouter un étudiant
                    </Link>
                </Button>
            </div>

            <div v-else class="hidden overflow-x-auto md:block">
                <table class="w-full text-sm">
                    <thead
                        class="border-b bg-muted/40 text-left text-xs font-medium tracking-wide text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-6 py-3">Étudiant</th>
                            <th class="px-4 py-3">Filière</th>
                            <th class="px-4 py-3">Sexe</th>
                            <th class="hidden px-4 py-3 lg:table-cell">
                                Naissance
                            </th>
                            <th class="hidden px-4 py-3 xl:table-cell">
                                Inscription
                            </th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr
                            v-for="(student, position) in students.data"
                            :key="student.id"
                            class="transition-colors hover:bg-muted/40"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <StudentAvatar
                                        :student="student"
                                        :index="position"
                                    />
                                    <div class="min-w-0">
                                        <Link
                                            :href="
                                                show({ student: student.id })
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
                            <td class="px-4 py-4">
                                <Badge variant="secondary">
                                    {{ student.filiere }}
                                </Badge>
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5"
                                    :class="
                                        student.sexe === 'M'
                                            ? 'text-blue-700 dark:text-blue-300'
                                            : 'text-rose-700 dark:text-rose-300'
                                    "
                                >
                                    <component
                                        :is="
                                            student.sexe === 'M' ? Mars : Venus
                                        "
                                        class="size-4"
                                    />
                                    {{ genderLabel(student.sexe) }}
                                </span>
                            </td>
                            <td
                                class="hidden px-4 py-4 text-muted-foreground lg:table-cell"
                            >
                                {{ formatShortDate(student.date_naissance) }}
                            </td>
                            <td
                                class="hidden px-4 py-4 text-muted-foreground xl:table-cell"
                            >
                                {{ formatShortDate(student.date_inscription) }}
                            </td>
                            <td class="px-6 py-4">
                                <div
                                    class="flex items-center justify-end gap-1"
                                >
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
                                            <Eye class="size-4" />
                                            <span class="sr-only">
                                                Voir {{ fullName(student) }}
                                            </span>
                                        </Link>
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                        title="Modifier"
                                    >
                                        <Link
                                            :href="
                                                edit({ student: student.id })
                                            "
                                        >
                                            <Pencil class="size-4" />
                                            <span class="sr-only">
                                                Modifier {{ fullName(student) }}
                                            </span>
                                        </Link>
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                        title="Supprimer"
                                        @click="askDelete(student)"
                                    >
                                        <Trash2 class="size-4" />
                                        <span class="sr-only">
                                            Supprimer {{ fullName(student) }}
                                        </span>
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="students.data.length > 0"
                class="space-y-3 p-4 md:hidden"
            >
                <div
                    v-for="(student, position) in students.data"
                    :key="student.id"
                    class="rounded-xl border p-4"
                >
                    <div class="flex items-start gap-3">
                        <StudentAvatar :student="student" :index="position" />
                        <div class="min-w-0 flex-1">
                            <Link
                                :href="show({ student: student.id })"
                                class="font-semibold hover:underline"
                            >
                                {{ fullName(student) }}
                            </Link>
                            <p class="text-xs text-muted-foreground">
                                {{ student.matricule }}
                            </p>
                        </div>
                        <Badge variant="secondary">{{ student.filiere }}</Badge>
                    </div>

                    <div
                        class="mt-3 grid grid-cols-2 gap-2 text-xs text-muted-foreground"
                    >
                        <span class="inline-flex items-center gap-1.5">
                            <component
                                :is="student.sexe === 'M' ? Mars : Venus"
                                class="size-3.5"
                            />
                            {{ genderLabel(student.sexe) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            Inscrit le
                            {{ formatShortDate(student.date_inscription) }}
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <Button variant="outline" size="sm" as-child>
                            <Link :href="show({ student: student.id })">
                                <Eye class="size-4" />
                                Voir
                            </Link>
                        </Button>
                        <Button variant="outline" size="sm" as-child>
                            <Link :href="edit({ student: student.id })">
                                <Pencil class="size-4" />
                                Modifier
                            </Link>
                        </Button>
                        <Button
                            variant="outline"
                            size="sm"
                            class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                            @click="askDelete(student)"
                        >
                            <Trash2 class="size-4" />
                            Supprimer
                        </Button>
                    </div>
                </div>
            </div>

            <div
                v-if="students.data.length > 0"
                class="flex flex-col gap-3 border-t px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <p class="text-sm text-muted-foreground">
                    Affichage de
                    <span class="font-medium text-foreground">
                        {{ students.from }}
                    </span>
                    à
                    <span class="font-medium text-foreground">
                        {{ students.to }}
                    </span>
                    sur
                    <span class="font-medium text-foreground">
                        {{ students.total }}
                    </span>
                    étudiants
                </p>

                <div
                    v-if="students.last_page > 1"
                    class="flex items-center gap-1"
                >
                    <Button
                        variant="outline"
                        size="icon-sm"
                        :disabled="!students.prev_page_url"
                        title="Page précédente"
                        @click="goToPage(students.current_page - 1)"
                    >
                        <ChevronLeft class="size-4" />
                        <span class="sr-only">Page précédente</span>
                    </Button>

                    <template
                        v-for="(page, pageIndex) in pageNumbers"
                        :key="`${page}-${pageIndex}`"
                    >
                        <span
                            v-if="page === null"
                            class="px-1 text-sm text-muted-foreground"
                        >
                            …
                        </span>
                        <Button
                            v-else
                            :variant="
                                page === students.current_page
                                    ? 'default'
                                    : 'outline'
                            "
                            size="icon-sm"
                            :title="`Page ${page}`"
                            @click="goToPage(page)"
                        >
                            {{ page }}
                        </Button>
                    </template>

                    <Button
                        variant="outline"
                        size="icon-sm"
                        :disabled="!students.next_page_url"
                        title="Page suivante"
                        @click="goToPage(students.current_page + 1)"
                    >
                        <ChevronRight class="size-4" />
                        <span class="sr-only">Page suivante</span>
                    </Button>
                </div>
            </div>
        </Card>

        <DeleteStudentDialog
            v-model:open="deleteOpen"
            :student="selectedStudent"
        />
    </div>
</template>
