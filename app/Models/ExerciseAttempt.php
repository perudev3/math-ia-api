<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class ExerciseAttempt extends Model {
    protected $fillable = ['user_id','practice','difficulty','question','options','correct_answer','points','expires_at','answered_at','is_correct'];
    protected $hidden = ['correct_answer'];
    protected function casts(): array { return ['options'=>'array','expires_at'=>'datetime','answered_at'=>'datetime','is_correct'=>'boolean']; }
    public function user() { return $this->belongsTo(User::class); }
}
