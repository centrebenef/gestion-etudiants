<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ChevronDown, Mars, Venus } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { FILIERES, localDateISO } from '@/lib/students';
import { cn } from '@/lib/utils';
import { index, show, store, update } from '@/routes/students';
import type { Student } from '@/types';

const props = withDefaults(
    defineProps<{
        student?: Student;
        suggestedMatricule?: string;
        submitLabel?: string;
    }>(),
    {
        submitLabel: 'Enregistrer',
    },
);

const form = useForm({
    matricule: props.student?.matricule ?? props.suggestedMatricule ?? '',
    nom: props.student?.nom ?? '',
    prenom: props.student?.prenom ?? '',
    date_naissance: props.student?.date_naissance?.slice(0, 10) ?? '',
    sexe: (props.student?.sexe ?? 'M') as 'M' | 'F',
    email: props.student?.email ?? '',
    telephone: props.student?.telephone ?? '',
    adresse: props.student?.adresse ?? '',
    filiere: props.student?.filiere ?? '',
    date_inscription:
        props.student?.date_inscription?.slice(0, 10) ?? localDateISO(),
});

const filiereOptions = computed(() => {
    const options = [...FILIERES];

    if (props.student?.filiere && !options.includes(props.student.filiere)) {
        options.unshift(props.student.filiere);
    }

    return options;
});

const today = localDateISO();

const cancelUrl = computed(() =>
    props.student ? show.url({ student: props.student.id }) : index.url(),
);

function submit(): void {
    if (props.student) {
        form.put(update.url({ student: props.student.id }), {
            preserveScroll: true,
        });

        return;
    }

    form.post(store.url(), { preserveScroll: true });
}
</script>

<template>
    <form class="space-y-8" @submit.prevent="submit">
        <section class="space-y-5">
            <div>
                <h3 class="text-base font-semibold">Identité de l'étudiant</h3>
                <p class="text-sm text-muted-foreground">
                    Informations personnelles et identification scolaire.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="matricule">
                        Matricule <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="matricule"
                        v-model="form.matricule"
                        name="matricule"
                        placeholder="ETU-2026-0001"
                        autocomplete="off"
                        :aria-invalid="!!form.errors.matricule"
                    />
                    <InputError :message="form.errors.matricule" />
                </div>

                <div class="grid gap-2">
                    <Label for="filiere">
                        Filière <span class="text-destructive">*</span>
                    </Label>
                    <div class="relative">
                        <select
                            id="filiere"
                            v-model="form.filiere"
                            name="filiere"
                            :aria-invalid="!!form.errors.filiere"
                            class="border-input focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 dark:aria-invalid:ring-destructive/40 h-9 w-full appearance-none rounded-md border bg-transparent px-3 pr-9 text-base shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                        >
                            <option value="" disabled>
                                Choisir une filière
                            </option>
                            <option
                                v-for="filiere in filiereOptions"
                                :key="filiere"
                                :value="filiere"
                            >
                                {{ filiere }}
                            </option>
                        </select>
                        <ChevronDown
                            class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                    </div>
                    <InputError :message="form.errors.filiere" />
                </div>

                <div class="grid gap-2">
                    <Label for="nom">
                        Nom <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="nom"
                        v-model="form.nom"
                        name="nom"
                        placeholder="DUPONT"
                        autocomplete="family-name"
                        :aria-invalid="!!form.errors.nom"
                    />
                    <InputError :message="form.errors.nom" />
                </div>

                <div class="grid gap-2">
                    <Label for="prenom">
                        Prénom <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="prenom"
                        v-model="form.prenom"
                        name="prenom"
                        placeholder="Marie"
                        autocomplete="given-name"
                        :aria-invalid="!!form.errors.prenom"
                    />
                    <InputError :message="form.errors.prenom" />
                </div>

                <div class="grid gap-2">
                    <Label for="date_naissance">
                        Date de naissance
                        <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="date_naissance"
                        v-model="form.date_naissance"
                        type="date"
                        name="date_naissance"
                        :max="today"
                        :aria-invalid="!!form.errors.date_naissance"
                    />
                    <InputError :message="form.errors.date_naissance" />
                </div>

                <div class="grid gap-2">
                    <Label>
                        Sexe <span class="text-destructive">*</span>
                    </Label>
                    <div class="grid grid-cols-2 gap-3">
                        <label
                            :class="
                                cn(
                                    'flex cursor-pointer items-center justify-center gap-2 rounded-md border px-3 py-2 text-sm font-medium transition-colors has-[:focus-visible]:ring-[3px] has-[:focus-visible]:ring-ring/50',
                                    form.sexe === 'M'
                                        ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-400/60 dark:bg-blue-500/10 dark:text-blue-300'
                                        : 'border-input hover:bg-accent',
                                )
                            "
                        >
                            <input
                                v-model="form.sexe"
                                type="radio"
                                name="sexe"
                                value="M"
                                class="sr-only"
                            />
                            <Mars class="size-4" />
                            Garçon
                        </label>
                        <label
                            :class="
                                cn(
                                    'flex cursor-pointer items-center justify-center gap-2 rounded-md border px-3 py-2 text-sm font-medium transition-colors has-[:focus-visible]:ring-[3px] has-[:focus-visible]:ring-ring/50',
                                    form.sexe === 'F'
                                        ? 'border-rose-500 bg-rose-50 text-rose-700 dark:border-rose-400/60 dark:bg-rose-500/10 dark:text-rose-300'
                                        : 'border-input hover:bg-accent',
                                )
                            "
                        >
                            <input
                                v-model="form.sexe"
                                type="radio"
                                name="sexe"
                                value="F"
                                class="sr-only"
                            />
                            <Venus class="size-4" />
                            Fille
                        </label>
                    </div>
                    <InputError :message="form.errors.sexe" />
                </div>
            </div>
        </section>

        <div class="h-px bg-border" />

        <section class="space-y-5">
            <div>
                <h3 class="text-base font-semibold">Coordonnées</h3>
                <p class="text-sm text-muted-foreground">
                    Comment joindre l'étudiant si nécessaire.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="email">
                        Email <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        name="email"
                        placeholder="marie.dupont@exemple.fr"
                        autocomplete="email"
                        :aria-invalid="!!form.errors.email"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="telephone">
                        Téléphone <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="telephone"
                        v-model="form.telephone"
                        type="tel"
                        name="telephone"
                        placeholder="06 12 34 56 78"
                        autocomplete="tel"
                        :aria-invalid="!!form.errors.telephone"
                    />
                    <InputError :message="form.errors.telephone" />
                </div>

                <div class="grid gap-2 md:col-span-2">
                    <Label for="adresse">Adresse</Label>
                    <textarea
                        id="adresse"
                        v-model="form.adresse"
                        name="adresse"
                        rows="3"
                        placeholder="12 rue des Écoles, 75001 Paris"
                        :aria-invalid="!!form.errors.adresse"
                        class="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 dark:aria-invalid:ring-destructive/40 flex w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                    />
                    <InputError :message="form.errors.adresse" />
                </div>
            </div>
        </section>

        <div class="h-px bg-border" />

        <section class="space-y-5">
            <div>
                <h3 class="text-base font-semibold">Scolarité</h3>
                <p class="text-sm text-muted-foreground">
                    Date d'inscription à l'établissement.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="date_inscription">
                        Date d'inscription
                        <span class="text-destructive">*</span>
                    </Label>
                    <Input
                        id="date_inscription"
                        v-model="form.date_inscription"
                        type="date"
                        name="date_inscription"
                        :max="today"
                        :aria-invalid="!!form.errors.date_inscription"
                    />
                    <InputError :message="form.errors.date_inscription" />
                </div>
            </div>
        </section>

        <div
            class="flex flex-col-reverse gap-3 border-t pt-6 sm:flex-row sm:items-center sm:justify-end"
        >
            <Button variant="outline" as-child>
                <Link :href="cancelUrl">Annuler</Link>
            </Button>
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                {{ form.processing ? 'Enregistrement...' : submitLabel }}
            </Button>
        </div>
    </form>
</template>
