<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class RegisteredUserController extends Controller
{
    public function create() { return view('auth.register'); }
    public function store(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:120'],'email'=>['required','string','lowercase','email','max:150','unique:users,email'],'password'=>['required','confirmed',Password::min(8)]]);
        $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
        $user->role='aprendiz'; $user->save();
        event(new Registered($user)); Auth::login($user);
        return redirect()->route('dashboard');
    }
}
