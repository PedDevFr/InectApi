<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EnrollmentController extends Controller
{
    /**
     * Cursos en los que está inscrito el estudiante autenticado.
     */
    public function index(): AnonymousResourceCollection
    {
        $courses = request()->user()->courses()->latest()->paginate(15);

        return CourseResource::collection($courses);
    }

    /**
     * Inscribirse a un curso.
     */
    public function store(Course $course): JsonResponse
    {
        $user = request()->user();

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return response()->json([
                'message' => 'Ya estás inscrito en este curso.',
            ], 422);
        }

        $user->courses()->attach($course->id);

        return response()->json([
            'message' => 'Te has inscrito correctamente al curso.',
            'course' => new CourseResource($course),
        ], 201);
    }
}
