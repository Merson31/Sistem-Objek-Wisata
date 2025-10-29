<?php
namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DepartmentFactory extends Factory
{
    // Tentukan model yang akan di-factory
    protected $model = Department::class;

    // Method definition untuk menghasilkan data default
    public function definition(): array
    {
        return [
            'name' => 'Dinas Pariwisata', // Nama tetap
            'email' => 'dinas@gmail.com', // Email tetap
            'email_verified_at' => now(), // Verified otomatis
            'password' => Hash::make('password'), // Hash password
            'remember_token' => Str::random(10), // Token acak
        ];
    }

    // Optional: Tambahkan method khusus jika diperlukan
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}