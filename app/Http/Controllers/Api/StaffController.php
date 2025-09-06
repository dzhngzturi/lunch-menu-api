<?php
// app/Http/Controllers/Api/StaffController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $r) {
        return User::query()
            ->when($r->filled('search'), fn($q) =>
                $q->where('name','like','%'.$r->search.'%')
                  ->orWhere('email','like','%'.$r->search.'%'))
            ->orderBy('name')
            ->paginate($r->integer('per_page', 20));
    }

    public function store(Request $r) {
        $data = $r->validate([
            'name' => ['required','string','max:255'],
            'email'=> ['required','email','max:255','unique:users,email'],
            'role' => ['required', Rule::in(['admin','staff'])],
            'is_active' => ['boolean'],
            'password' => ['nullable','string','min:8'],
        ]);

        // 👇 гарантираме, че ако не е подадено, е true
        $data['is_active'] = $data['is_active'] ?? true;

        $plain = $data['password'] ?? str()->password(12);
        $data['password'] = Hash::make($plain);

        $u = User::create($data);

        return response()->json([
            'user' => $u->only(['id','name','email','role','is_active']),
            'temp_password' => $plain,
        ], 201);
    }

    public function show(User $user) {
        return response()->json($user->only(['id','name','email','role','is_active']));
    }

    public function update(Request $r, User $user) {
        $data = $r->validate([
            'name' => ['sometimes','required','string','max:255'],
            'email'=> ['sometimes','required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'role' => ['sometimes','required', Rule::in(['admin','staff'])],
            'is_active' => ['sometimes','boolean'],
            'password' => ['nullable','string','min:8'],
        ]);
        if (array_key_exists('password',$data) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else unset($data['password']);

        $user->update($data);
        return response()->json($user->only(['id','name','email','role','is_active']));
    }

    // „Delete“ = деактивация
    public function destroy(User $user) {
        $user->update(['is_active' => false]);
        return response()->json(['ok' => true]);
    }
}
