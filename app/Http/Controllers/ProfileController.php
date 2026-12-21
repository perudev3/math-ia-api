<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ProfileController extends Controller {
 public function show(Request $request) { return response()->json(['data'=>['user'=>$request->user()]]); }
 public function update(Request $request) {
  $data=$request->validate(['name'=>'sometimes|required|string|max:120']);
  $request->user()->update($data);
  return response()->json(['data'=>['user'=>$request->user()->fresh()]]);
 }
}
