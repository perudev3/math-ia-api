<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
class AuthController extends Controller {
 public function register(Request $request) {
  $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email:rfc,dns|max:190|unique:users,email','password'=>'required|string|min:8|confirmed']);
  $user=User::create($data + ['last_life_refill_at'=>now()]);
  return response()->json(['data'=>['user'=>$user,'token'=>$user->createToken('math-ia-mobile')->plainTextToken]],201);
 }
 public function login(Request $request) {
  $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
  $user=User::where('email',$data['email'])->first();
  if (!$user || !Hash::check($data['password'],$user->password)) throw ValidationException::withMessages(['email'=>['Credenciales incorrectas.']]);
  return response()->json(['data'=>['user'=>$user,'token'=>$user->createToken('math-ia-mobile')->plainTextToken]]);
 }
 public function logout(Request $request) { $request->user()->currentAccessToken()?->delete(); return response()->json(['data'=>['message'=>'Sesión cerrada']]); }
}
