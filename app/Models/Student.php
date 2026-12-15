<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $matricule
 * @property string $nom
 * @property string $prenom
 * @property Carbon $date_naissance
 * @property string $sexe
 * @property string $email
 * @property string $telephone
 * @property string|null $adresse
 * @property string $filiere
 * @property Carbon $date_inscription
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'matricule',
    'nom',
    'prenom',
    'date_naissance',
    'sexe',
    'email',
    'telephone',
    'adresse',
    'filiere',
    'date_inscription',
])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'date_inscription' => 'date',
        ];
    }

    /**
     * Search students by name, surname, matricule or email.
     *
     * @param  Builder<Student>  $query
     * @return Builder<Student>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term): void {
            $query->where('nom', 'like', "%{$term}%")
                ->orWhere('prenom', 'like', "%{$term}%")
                ->orWhere('matricule', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }
}
