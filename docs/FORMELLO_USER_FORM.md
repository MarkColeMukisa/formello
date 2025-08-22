# User Form with Formello (Documentation)

## Prerequisites
- Laravel app running at `formello.test`
- Package installed:
  ```bash
  composer require metalogico/laravel-formello
  ```
- Assets published:
  ```bash
  php artisan vendor:publish --tag=formello-assets
  ```
- (Optional) Auto-update assets in `composer.json`:
  ```json
  "scripts": {
    "post-update-cmd": [
      "@php artisan vendor:publish --tag=formello-assets --force"
    ]
  }
  ```

## Form Class
### 1. Generate (choose one method)
- Artisan generator (preferred if you want scaffold of fillable fields):
  ```bash
  php artisan make:formello --model=User UserForm
  ```
  (If you omit the class name, it infers from model.)
- Manual creation: create file `app/Forms/UserForm.php` with the content below.

### 2. Implementation
`app/Forms/UserForm.php`
```php
namespace App\Forms;

use Metalogico\Formello\Formello;

class UserForm extends Formello
{
    protected function create(): array
    {
        return [
            'method' => 'POST',
            'action' => route('users.store'),
        ];
    }

    protected function edit(): array
    {
        return [
            'method' => 'PATCH',
            'action' => route('users.update', $this->model->id),
        ];
    }

    protected function fields(): array
    {
        return [
            'name' => ['label' => __('Name')],
            'email' => ['label' => __('Email')],
            'password' => ['label' => __('Password')],
        ];
    }
}
```

## Model Check
`app/Models/User.php` includes:
```php
protected $fillable = ['name','email','password'];
protected function casts(): array { return ['password' => 'hashed']; }
```

## Controller
`app/Http/Controllers/UserController.php`
```php
class UserController extends Controller
{
    public function create()
    {
        $formello = new UserForm(User::class);
        return view('index', compact('formello'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8'],
        ]);

        User::create($data);

        return redirect()->route('users.create')
            ->with('status', 'User created successfully.');
    }
}
```

## Routes
`routes/web.php`
```php
Route::get('/', fn() => view('welcome'));
Route::get('/index', fn() => view('index'));

Route::get('/users', fn() => redirect()->route('users.create'));
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::get('/user/create', fn() => redirect()->route('users.create')); // singular redirect
Route::post('/users', [UserController::class, 'store'])->name('users.store');
```

## Blade Template
`resources/views/index.blade.php`
```blade
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@formelloStyles
...
@if (session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
@endif

{!! $formello->render() !!}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@formelloScripts
```

## Access
- Create form: `http://formello.test/users/create`
- Redirects supported: `/users` and `/user/create`

## 404 Resolution
Issue: Visiting `/user/create` (singular) produced 404. Fix: added redirect route.

## Submission Flow
1. Load form (GET `/users/create`)
2. Submit (POST `/users`)
3. Redirect back with flash message

## Optional Enhancements
- Add password confirmation field + `confirmed` rule
- Implement edit/update route
- Write feature test (Pest)
- Add widgets (`'widget' => 'select'`, etc.)

## Verification
```bash
php artisan route:list
```
Check form renders and user persists after submission.

---

Add edits or extensions as needed.
