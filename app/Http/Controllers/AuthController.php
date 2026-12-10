<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthController {
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:255|unique:users','password'=>'required|string|min:8|max:128']);$data['password']=Hash::make($data['password']);$data['role']='USER';return $this->session(User::create($data),201);}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string']);$user=User::where('email',$data['email'])->first();abort_unless($user && Hash::check($data['password'],$user->password),401,'Invalid credentials');return $this->session($user);}
 private function session(User $user,int $code=200){return response()->json(['data'=>['user'=>$user,'token'=>$user->createToken('taskflow')->plainTextToken]],$code);}
 public function logout(Request $r){$r->user()->currentAccessToken()->delete();return response()->json(['data'=>null]);}
}