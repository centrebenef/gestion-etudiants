import type { Student } from '@/types';

export const FILIERES = [
    'Informatique',
    'Gestion',
    'Droit',
    'Médecine',
    'Génie Civil',
    'Comptabilité',
    'Marketing',
    'Réseaux & Télécoms',
];

export function formatDate(value: string): string {
    return new Intl.DateTimeFormat('fr-FR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(`${value.slice(0, 10)}T00:00:00`));
}

export function localDateISO(date: Date = new Date()): string {
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${date.getFullYear()}-${month}-${day}`;
}

export function formatShortDate(value: string): string {
    return new Intl.DateTimeFormat('fr-FR', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(new Date(`${value.slice(0, 10)}T00:00:00`));
}

export function fullName(student: Pick<Student, 'prenom' | 'nom'>): string {
    return `${student.prenom} ${student.nom}`;
}

export function initials(student: Pick<Student, 'prenom' | 'nom'>): string {
    return `${student.prenom.charAt(0)}${student.nom.charAt(0)}`.toUpperCase();
}

export function genderLabel(sexe: Student['sexe']): string {
    return sexe === 'M' ? 'Garçon' : 'Fille';
}

export function ageFromBirthDate(value: string): number {
    const birthDate = new Date(`${value.slice(0, 10)}T00:00:00`);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();

    const hasNotHadBirthday =
        today.getMonth() < birthDate.getMonth() ||
        (today.getMonth() === birthDate.getMonth() &&
            today.getDate() < birthDate.getDate());

    if (hasNotHadBirthday) {
        age--;
    }

    return age;
}

export function avatarTone(index: number): string {
    const tones = [
        'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
        'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
        'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
        'bg-violet-100 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300',
        'bg-rose-100 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300',
    ];

    return tones[index % tones.length];
}
