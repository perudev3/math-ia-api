<?php
namespace Tests\Unit;
use App\Services\ExerciseGenerator;
use PHPUnit\Framework\TestCase;
class ExerciseGeneratorTest extends TestCase {
 public function test_generated_answer_is_one_of_the_options(): void {
  foreach (['sumas','restas','multiplicaciones','divisiones','series','mixto'] as $practice) {
   $exercise=(new ExerciseGenerator())->generate($practice,2);
   $this->assertContains($exercise['answer'],$exercise['options']);
   $this->assertCount(4,$exercise['options']);
  }
 }
 public function test_subtraction_never_generates_negative_answers(): void {
  $exercise=(new ExerciseGenerator())->generate('restas',5);
  $this->assertGreaterThanOrEqual(0,(int)$exercise['answer']);
 }
}
