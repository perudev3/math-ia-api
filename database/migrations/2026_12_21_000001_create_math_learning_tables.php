<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('practice_progress', function (Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('practice',40); $table->unsignedInteger('level')->default(1);
   $table->unsignedInteger('completed_exercises')->default(0); $table->unsignedInteger('total_points')->default(0); $table->timestamps(); $table->unique(['user_id','practice']);
  });
  Schema::create('exercise_attempts', function (Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('practice',40); $table->unsignedTinyInteger('difficulty')->default(1);
   $table->text('question'); $table->json('options'); $table->string('correct_answer',100); $table->unsignedSmallInteger('points')->default(20);
   $table->timestamp('expires_at'); $table->timestamp('answered_at')->nullable(); $table->boolean('is_correct')->nullable(); $table->timestamps(); $table->index(['user_id','answered_at']);
  });
  Schema::create('ai_conversations', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('title')->nullable(); $table->timestamps(); });
  Schema::create('ai_messages', function (Blueprint $table) { $table->id(); $table->foreignId('ai_conversation_id')->constrained('ai_conversations')->cascadeOnDelete(); $table->string('sender',10); $table->text('message'); $table->timestamps(); $table->index(['ai_conversation_id','id']); });
 }
 public function down(): void { Schema::dropIfExists('ai_messages'); Schema::dropIfExists('ai_conversations'); Schema::dropIfExists('exercise_attempts'); Schema::dropIfExists('practice_progress'); }
};
