<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthTest extends TestCase {
 use RefreshDatabase;
 public function test_user_can_register_and_access_protected_profile(): void {
  $response=$this->postJson('/api/v1/auth/register',[
   'name'=>'Alumno Demo','email'=>'alumno@example.com','password'=>'ClaveSegura123','password_confirmation'=>'ClaveSegura123'
  ]);
  $response->assertCreated()->assertJsonStructure(['data'=>['user'=>['id','name','email'],'token']]);
  $token=$response->json('data.token');
  $this->withHeader('Authorization','Bearer '.$token)->getJson('/api/v1/me')->assertOk()->assertJsonPath('data.user.email','alumno@example.com');
 }
 public function test_dashboard_requires_authentication(): void {
  $this->getJson('/api/v1/dashboard')->assertUnauthorized();
 }
}
