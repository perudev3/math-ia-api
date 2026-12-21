<?php
namespace App\Services;
class ExerciseGenerator {
 public function generate(string $practice, int $difficulty): array {
  $difficulty=max(1,min(10,$difficulty));
  if ($practice==='mixto') $practice=['sumas','restas','multiplicaciones','divisiones'][random_int(0,3)];
  if ($practice==='series') {
   $start=random_int(1,20*$difficulty); $step=random_int(2,5*$difficulty); $answer=$start+$step*4;
   $question='¿Qué número sigue en la serie? '.$start.', '.($start+$step).', '.($start+2*$step).', '.($start+3*$step).', ?';
  } else {
   $max=10*$difficulty; $a=random_int(1,$max); $b=random_int(1,$max);
   if ($practice==='restas') { if($b>$a) [$a,$b]=[$b,$a]; $answer=$a-$b; $symbol='−'; }
   elseif ($practice==='multiplicaciones') { $a=random_int(1,10*$difficulty); $b=random_int(1,10); $answer=$a*$b; $symbol='×'; }
   elseif ($practice==='divisiones') { $b=random_int(1,max(2,10*$difficulty)); $answer=random_int(1,10*$difficulty); $a=$b*$answer; $symbol='÷'; }
   else { $answer=$a+$b; $symbol='+'; $practice='sumas'; }
   $question="$a $symbol $b = ?";
  }
  $choices=[$answer];
  while(count($choices)<4) {
   $candidate=max(0,$answer+random_int(-max(5,$difficulty*5),max(5,$difficulty*5)));
   if(!in_array($candidate,$choices,true)) $choices[]=$candidate;
  }
  shuffle($choices);
  return ['practice'=>$practice,'question'=>$question,'options'=>array_map('strval',$choices),'answer'=>(string)$answer,'points'=>20];
 }
}
