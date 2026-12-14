<?php
/**
 * Controlador de Cursos de Belleza - Bonita Shop Academia
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CourseModel;
use App\Models\ContactModel;

class CourseController extends Controller
{
    public function index(): void
    {
        $courseModel = new CourseModel();
        $allCourses = $courseModel->getAll();
        $searchQuery = trim((string)($_GET['q'] ?? ''));
        $courses = $courseModel->filterByQuery($searchQuery);

        $selectedSlug = trim((string)($_GET['curso'] ?? ''));
        $selectedCourse = $selectedSlug !== '' ? $courseModel->find($selectedSlug) : null;

        $enrollmentSuccess = false;
        $enrollmentError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_enrollment'])) {
            $name   = trim((string)($_POST['name'] ?? ''));
            $phone  = trim((string)($_POST['phone'] ?? ''));
            $email  = trim((string)($_POST['email'] ?? ''));
            $course = trim((string)($_POST['course_name'] ?? ''));
            $notes  = trim((string)($_POST['notes'] ?? ''));

            if ($name === '' || $phone === '' || $course === '') {
                $enrollmentError = 'Por favor completa tu nombre, número de celular y el curso de interés.';
            } else {
                $contactModel = new ContactModel();
                $contactModel->saveInquiry([
                    'name'    => $name,
                    'phone'   => $phone,
                    'email'   => $email,
                    'subject' => 'Preinscripción a Curso: ' . $course,
                    'message' => $notes !== '' ? $notes : 'Solicito información de cupos e inscripción para el curso ' . $course,
                ]);
                $enrollmentSuccess = true;
            }
        }

        $this->render('courses', [
            'currentPage'       => 'cursos',
            'pageTitle'         => 'Cursos de Belleza',
            'courses'           => $courses,
            'allCourses'        => $allCourses,
            'searchQuery'       => $searchQuery,
            'selectedCourse'    => $selectedCourse,
            'enrollmentSuccess' => $enrollmentSuccess,
            'enrollmentError'   => $enrollmentError,
        ]);
    }
}
