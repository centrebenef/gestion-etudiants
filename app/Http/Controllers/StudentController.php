<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    /**
     * Display a paginated listing of the students.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('q')->trim()->toString();

        $students = Student::query()
            ->search($search)
            ->latest('date_inscription')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Students/Index', [
            'students' => $students,
            'filters' => [
                'q' => $search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(): Response
    {
        return Inertia::render('Students/Create', [
            'suggestedMatricule' => $this->suggestedMatricule(),
        ]);
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::query()->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "L'étudiant {$student->prenom} {$student->nom} a été ajouté avec succès.",
        ]);

        return to_route('students.show', $student);
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student): Response
    {
        return Inertia::render('Students/Show', [
            'student' => $student,
        ]);
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student): Response
    {
        return Inertia::render('Students/Edit', [
            'student' => $student,
        ]);
    }

    /**
     * Update the specified student in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Les informations de {$student->prenom} {$student->nom} ont été mises à jour.",
        ]);

        return to_route('students.show', $student);
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $fullName = "{$student->prenom} {$student->nom}";

        $student->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "L'étudiant {$fullName} a été supprimé.",
        ]);

        return to_route('students.index');
    }

    /**
     * Build a matricule suggestion for a new student.
     */
    private function suggestedMatricule(): string
    {
        $nextNumber = (int) Student::query()->max('id') + 1;

        return sprintf('ETU-%s-%04d', now()->year, $nextNumber);
    }
}
