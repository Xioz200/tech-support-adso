<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('buscar'), fn($q)=>$q->where(fn($s)=>$s->where('name','like','%'.$request->buscar.'%')->orWhere('email','like','%'.$request->buscar.'%')))
            ->when($request->filled('role'), fn($q)=>$q->where('role',$request->role))
            ->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.users.index',compact('users'));
    }
    public function create() { return view('admin.users.create'); }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>['required','string','max:120'],
            'email'=>['required','email','max:150','unique:users,email'],
            'role'=>['required',Rule::in(['admin','instructor','aprendiz'])],
            'password'=>['nullable','string','min:8'],
        ]);
        $temporary = blank($data['password'] ?? null) ? Str::random(16) : null;
        $user = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'] ?? $temporary)]);
        $user->role = $data['role']; $user->save();
        return redirect()->route('admin.users.index')->with('success','Usuario creado. '.($temporary ? 'Contraseña temporal (mostrar solo esta vez): '.$temporary : ''));
    }
    public function edit(User $user) { return view('admin.users.edit',compact('user')); }
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'=>['required','string','max:120'],
            'email'=>['required','email','max:150',Rule::unique('users','email')->ignore($user->id)],
            'role'=>['required',Rule::in(['admin','instructor','aprendiz'])],
            'password'=>['nullable','string','min:8'],
        ]);
        $user->name=$data['name']; $user->email=$data['email']; $user->role=$data['role'];
        if (!blank($data['password'] ?? null)) $user->password=Hash::make($data['password']);
        $user->save();
        return redirect()->route('admin.users.index')->with('success','Usuario actualizado.');
    }
    public function destroy(User $user)
    {
        abort_if($user->is(auth()->user()), 403, 'No puedes eliminar tu propia cuenta desde administración.');
        $user->delete();
        return redirect()->route('admin.users.index')->with('success','Usuario eliminado.');
    }
}
