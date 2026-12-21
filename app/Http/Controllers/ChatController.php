<?php
namespace App\Http\Controllers;
use App\Models\AiConversation;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;
class ChatController extends Controller {
 public function create(Request $request) {
  $conversation=$request->user()->conversations()->create(['title'=>'Nueva conversación']);
  return response()->json(['data'=>$conversation],201);
 }
 public function index(Request $request) { return response()->json(['data'=>$request->user()->conversations()->latest()->paginate(20)]); }
 public function messages(Request $request,AiConversation $conversation) {
  $this->authorizeConversation($request,$conversation);
  return response()->json(['data'=>$conversation->messages()->orderBy('id')->paginate(50)]);
 }
 public function send(Request $request,AiConversation $conversation,GeminiService $gemini) {
  $this->authorizeConversation($request,$conversation);
  $data=$request->validate(['message'=>'required|string|min:1|max:4000']);
  $history=$conversation->messages()->orderByDesc('id')->take(20)->get()->reverse()->map(fn($m)=>['sender'=>$m->sender,'message'=>$m->message])->values()->all();
  try { $reply=$gemini->reply($history,$data['message']); }
  catch(RuntimeException $e) { return response()->json(['message'=>$e->getMessage()],503); }
  return DB::transaction(function() use($conversation,$data,$reply) {
   $userMessage=$conversation->messages()->create(['sender'=>'user','message'=>$data['message']]);
   $aiMessage=$conversation->messages()->create(['sender'=>'ai','message'=>$reply]);
   if($conversation->title==='Nueva conversación') $conversation->update(['title'=>mb_substr($data['message'],0,80)]);
   return response()->json(['data'=>['user_message'=>$userMessage,'assistant_message'=>$aiMessage]]);
  });
 }
 private function authorizeConversation(Request $request,AiConversation $conversation): void { if($conversation->user_id!==$request->user()->id) abort(404); }
}
