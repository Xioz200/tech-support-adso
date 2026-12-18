<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class ProfileController extends Controller
{
    public function edit(Request $request) { return view('profile.edit',['user'=>$request->user()]); }
    public function update(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:120'],'email'=>['required','email','max:150','unique:users,email,'.$request->user()->id]]);
        $request->user()->fill($data)->save();
        return back()->with('success','Perfil actualizado.');
    }
    public function destroy(Request $request)
    {
        $request->validate(['password'=>['required','current_password']]);
        $user=$request->user(); auth()->logout(); $user->delete();
        return redirect('/')->with('success','Cuenta eliminada.');
    }
}
