<?php
namespace App\Http\Controllers;
use App\Models\ExerciseAttempt;
use App\Models\PracticeProgress;
use App\Services\ExerciseGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ExerciseController extends Controller {
 public function store(Request $request, ExerciseGenerator $generator) {
  $data=$request->validate(['practice'=>'required|string|in:sumas,restas,multiplicaciones,divisiones','difficulty'=>'nullable|integer|min:1|max:10']);
  $user=$request->user(); if($user->lives<1) return response()->json(['message'=>'No tienes vidas disponibles.'],429);
  $exercise=$generator->generate($data['practice'],$data['difficulty']??1);
  $attempt=ExerciseAttempt::create(['user_id'=>$user->id,'practice'=>$exercise['practice'],'difficulty'=>$data['difficulty']??1,'question'=>$exercise['question'],'options'=>$exercise['options'],'correct_answer'=>$exercise['answer'],'points'=>20,'expires_at'=>now()->addMinutes(20)]);
  return response()->json(['data'=>['id'=>$attempt->id,'question'=>$attempt->question,'options'=>$attempt->options,'points'=>20]],201);
 }
 public function answer(Request $request, ExerciseAttempt $exercise) {
  $data=$request->validate(['answer'=>'required|string|max:100']);
  if($exercise->user_id!==$request->user()->id) abort(404);
  if($exercise->answered_at) return response()->json(['message'=>'Este ejercicio ya fue respondido.'],409);
  if($exercise->expires_at->isPast()) return response()->json(['message'=>'El ejercicio expiró.'],410);
  return DB::transaction(function() use($request,$exercise,$data) {
   $user=$request->user()->newQuery()->lockForUpdate()->findOrFail($request->user()->id);
   $attempt=ExerciseAttempt::whereKey($exercise->id)->lockForUpdate()->firstOrFail();
   if($attempt->answered_at) return response()->json(['message'=>'Este ejercicio ya fue respondido.'],409);
   $correct=hash_equals((string)$attempt->correct_answer,(string)$data['answer']);
   $attempt->update(['answered_at'=>now(),'is_correct'=>$correct]);
   if($correct) {
    $points=$attempt->points; $user->increment('total_xp',$points);
    $progress=PracticeProgress::firstOrCreate(['user_id'=>$user->id,'practice'=>$attempt->practice]);
    $progress->increment('completed_exercises'); $progress->increment('total_points',$points);
   } else {
    $points=0; $user->decrement('lives'); $user->refresh();
   }
   return response()->json(['data'=>['correct'=>$correct,'expected_answer'=>$attempt->correct_answer,'points_awarded'=>$points,'total_xp'=>$user->total_xp,'lives_remaining'=>$user->lives]]);
  });
 }
}
