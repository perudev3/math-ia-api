<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class DashboardController extends Controller {
 public function show(Request $request) {
  $user=$request->user();
  return response()->json(['data'=>['user'=>['name'=>$user->name,'email'=>$user->email],'total_xp'=>$user->total_xp,'streak'=>$user->streak,'level'=>max(1,(int)floor($user->total_xp/100)+1),'lives'=>$user->lives,'completed_count'=>$user->progress()->sum('completed_exercises'),'progress'=>$user->progress()->get()]]);
 }
 public function progress(Request $request) { return response()->json(['data'=>$request->user()->progress()->orderBy('practice')->get()]); }
}
