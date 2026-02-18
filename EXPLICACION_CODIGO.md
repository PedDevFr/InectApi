# Explicación del Código - API Plataforma de Cursos

## 1. Arquitectura General

```
app/
├── Enums/
│   └── Role.php              # Enum para roles (admin, estudiante)
├── Http/
│   ├── Controllers/Api/      # Controladores específicos de la API
│   ├── Middleware/           # EnsureUserIsAdmin
│   ├── Requests/             # FormRequests para validación
│   └── Resources/            # Transformadores JSON (UserResource, CourseResource)
├── Models/
│   ├── User.php              # Usuario con relaciones y HasApiTokens
│   └── Course.php            # Curso con relación a usuarios
routes/
└── api.php                   # Rutas de la API versionadas (v1)
```

---

## 2. Enum Role (`app/Enums/Role.php`)

**¿Por qué un Enum?** Evita "strings mágicos" como `'admin'` dispersos en el código. Proporciona autocompletado, validación en tiempo de compilación y cast automático en Eloquent.

```php
enum Role: string
{
    case Admin = 'admin';
    case Estudiante = 'estudiante';
}
```

El modelo User usa `'role' => Role::class` en sus casts, así al leer de BD obtenemos un `Role`, no un string.

---

## 3. Modelos

### User (`app/Models/User.php`)

- **HasApiTokens** (Sanctum): Permite `$user->createToken('nombre')` para generar tokens de acceso.
- **Relación courses()**: `belongsToMany` con Course a través de `course_user`. Un usuario tiene muchos cursos (inscripciones).
- **Métodos isAdmin() / isEstudiante()**: Atajos para verificar el rol en controladores o políticas.

### Course (`app/Models/Course.php`)

- **Relación users()**: Inversa de la relación en User. Un curso tiene muchos usuarios inscritos.
- **Cast price**: `decimal:2` para trabajar siempre con precisión correcta.

---

## 4. Middleware EnsureUserIsAdmin

**Ubicación:** `app/Http/Middleware/EnsureUserIsAdmin.php`

Comprueba que el usuario autenticado tenga rol `Admin`. Si no, devuelve JSON 403. Se usa en el grupo de rutas administrativas para proteger:

- Crear/editar/eliminar cursos
- Listar todos los usuarios

---

## 5. FormRequests

### RegisterRequest

- **authorize()**: `true` porque el registro es público.
- **rules()**: name, email único, password con confirmación y mínimo 8 caracteres.
- **messages()**: Mensajes en español para mejor UX.

### LoginRequest

- Valida email y password. La lógica de credenciales está en `AuthController::login()`.

### StoreCourseRequest / UpdateCourseRequest

- Store: `title` obligatorio, `description` opcional, `price` obligatorio y ≥ 0.
- Update: usa `sometimes` para que solo se validen los campos enviados (actualización parcial).

---

## 6. API Resources

**¿Por qué Resources?** Controlan exactamente qué datos se exponen en JSON. Evitan filtrar manualmente y mantienen respuestas consistentes.

### UserResource

Expone `id`, `name`, `email`, `role`. **Nunca** expone `password` ni `remember_token`.

### CourseResource

Expone `id`, `title`, `description`, `price`. El precio se convierte a `float` para JSON.

---

## 7. Controladores

### AuthController

- **register()**: Crea usuario con rol `Estudiante`, genera token Sanctum y devuelve usuario + token.
- **login()**: Valida credenciales con `Auth::attempt()`, revoca tokens anteriores, genera uno nuevo.
- **logout()**: Elimina el token actual del usuario.

### CourseController

- **index()**: Lista cursos paginados (15 por página).
- **store()**: Crea curso (solo admin por middleware).
- **show()**: Usa Route Model Binding para `Course $course`.
- **update()** / **destroy()**: Solo admin.

### EnrollmentController

- **index()**: `request()->user()->courses()` paginados (mis cursos).
- **store()**: Attach del curso al usuario. Devuelve 422 si ya está inscrito.

### UserController

- **index()**: Lista usuarios paginados (solo admin).

---

## 8. Rutas (`routes/api.php`)

Estructura:

1. **Públicas**: register, login.
2. **auth:sanctum**: logout, courses (GET), my-courses, enroll.
3. **admin**: store/update/destroy courses, GET users.

La ruta `courses/{course}` usa **Route Model Binding**: Laravel resuelve automáticamente el modelo por el ID en la URL.

---

## 9. Migraciones

- **users**: Se añadió columna `role` con valor por defecto `estudiante`.
- **courses**: title, description, price.
- **course_user**: Tabla pivote con `user_id`, `course_id` y `unique` para evitar inscripciones duplicadas.

---

## 10. Seeder AdminSeeder

Crea un usuario admin con `admin@plataforma.local` / `password`. Usa `updateOrCreate` para ser idempotente (no duplica si ya existe).
