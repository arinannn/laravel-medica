<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class UserFactory extends Factory {
    public function definition(): array { return ['lastname'=>fake()->lastName(),'firstname'=>fake()->firstName(),'middlename'=>null,'tel'=>'+79991234567','email'=>fake()->unique()->safeEmail(),'login'=>fake()->unique()->userName(),'email_verified_at'=>now(),'password'=>Hash::make('password123'),'remember_token'=>Str::random(10)]; }
    public function unverified(): static { return $this->state(fn()=>['email_verified_at'=>null]); }
}