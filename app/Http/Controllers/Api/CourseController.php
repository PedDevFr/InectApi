<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    /**
     * Listado de cursos con paginación.
     */
    public function index(): AnonymousResourceCollection
    {
        $courses = Course::query()->latest()->paginate(15);

        return CourseResource::collection($courses);
    }

    /**
     * Crear un nuevo curso (solo admin).
     */
    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = Course::query()->create($request->validated());

        return response()->json([
            'message' => 'Curso creado correctamente.',
            'course' => new CourseResource($course),
        ], 201);
    }

    /**
     * Ver detalle de un curso.
     */
    public function show(Course $course): CourseResource
    {
        return new CourseResource($course);
    }

    /**
     * Actualizar un curso (solo admin).
     */
    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return response()->json([
            'message' => 'Curso actualizado correctamente.',
            'course' => new CourseResource($course->fresh()),
        ]);
    }

    /**
     * Eliminar un curso (solo admin).
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json(['message' => 'Curso eliminado correctamente.'], 200);
    }
}
