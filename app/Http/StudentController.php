<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\StudentRepositoryInterface;

class StudentController extends Controller
{
    protected $studentRepo;

    // Репозиторийді автоматты түрде енгіземіз (Dependency Injection)
    public function __construct(StudentRepositoryInterface $studentRepo)
    {
        $this->studentRepo = $studentRepo;
    }

    public function index()
    {
        $students = $this->studentRepo->getAllWithGrades();
        $stats = $this->studentRepo->getStats();

        return view('dashboard', compact('students', stats));
    }
}