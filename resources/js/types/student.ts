export type Student = {
    id: number;
    matricule: string;
    nom: string;
    prenom: string;
    date_naissance: string;
    sexe: 'M' | 'F';
    email: string;
    telephone: string;
    adresse: string | null;
    filiere: string;
    date_inscription: string;
    created_at: string;
    updated_at: string;
};

export type StudentStats = {
    total: number;
    garcons: number;
    filles: number;
    recent: number;
};

export type FiliereCount = {
    filiere: string;
    total: number;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: PaginationLink[];
    first_page_url: string;
    last_page_url: string;
    next_page_url: string | null;
    prev_page_url: string | null;
    path: string;
};
