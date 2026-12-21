<?php
namespace App\Services;
class ExerciseGenerator {
 public function generate(string $practice, int $difficulty): array {
  $difficulty=max(1,min(10,$difficulty)); $max=10*$difficulty;
  $a=random_int(1,$max); $b=random_int(1,$max);
  $practice=strtolower($practice);
  if ($practice==='restas') { if($b>$a) [$a,$b]=[$b,$a]; $answer=$a-$b; $symbol='−'; }
  elseif ($practice==='multiplicaciones') { $a=random_int(1,10*$difficulty); $b=random_int(1,10); $answer=$a*$b; $symbol='×'; }
  elseif ($practice==='divisiones') { $b=random_int(1,max(2,10*$difficulty)); $answer=random_int(1,10*$difficulty); $a=$b*$answer; $symbol='÷'; }
  else { $answer=$a+$b; $symbol='+'; $practice='sumas'; }
  $choices=[$answer]; while(count($choices)<4){$candidate=max(0,$answer+random_int(-max(5,$difficulty*5),max(5,$difficulty*5)));if(!in_array($candidate,$choices,true))$choices[]=$candidate;}
  shuffle($choices);
  return ['practice'=>$practice,'question'=>"$a $symbol $b = ?",'options'=>array_map('strval',$choices),'answer'=>(string)$answer,'points'=>20];
 }
}
