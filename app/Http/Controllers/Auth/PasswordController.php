<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class PasswordController extends Controller
{
    public function update(Request $request)
    {
        $data=$request->validate([
            'current_password'=>['required','current_password'],
            'password'=>['required','confirmed',Password::min(8)],
        ],[
            'current_password.current_password'=>'La contraseña actual no es correcta.',
            'password.confirmed'=>'La confirmación no coincide.',
        ]);
        $request->user()->update(['password'=>Hash::make($data['password'])]);
        return back()->with('status','password-updated');
    }
}
