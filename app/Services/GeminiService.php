<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use RuntimeException;
class GeminiService {
 public function reply(array $history, string $message): string {
  $key=config('services.gemini.key'); $model=config('services.gemini.model');
  if(!$key) throw new RuntimeException('El servicio de tutoría no está configurado.');
  $contents=[];
  foreach($history as $item) $contents[]=['role'=>$item['sender']==='ai'?'model':'user','parts'=>[['text'=>$item['message']]]];
  $contents[]=['role'=>'user','parts'=>[['text'=>"Responde en español, con explicaciones pedagógicas y claras para un estudiante. Pregunta: ".$message]]];
  $response=Http::timeout(35)->retry(1,300)->post(rtrim(config('services.gemini.base_url'),'/').'/models/'.$model.':generateContent?key='.$key,['contents'=>$contents,'generationConfig'=>['temperature'=>0.55,'maxOutputTokens'=>900]]);
  if(!$response->successful()) throw new RuntimeException('Gemini no pudo procesar la solicitud.');
  $text=$response->json('candidates.0.content.parts.0.text');
  if(!is_string($text)||trim($text)==='') throw new RuntimeException('Gemini devolvió una respuesta vacía.');
  return trim($text);
 }
}
