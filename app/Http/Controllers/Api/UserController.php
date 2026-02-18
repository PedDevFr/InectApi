<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    /**
     * Listado de todos los usuarios (solo admin).
     */
    public function index(): AnonymousResourceCollection
    {
        $users = User::query()->latest()->paginate(15);

        return UserResource::collection($users);
    }
}
