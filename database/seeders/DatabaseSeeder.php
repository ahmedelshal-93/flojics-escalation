<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. إنشاء مستخدم Admin عشان نقدر نسجل دخول (لو احتجنا Authentication)
        // وكمان عشان الـ auth()->id() في الكود يشتغل
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 2. إنشاء 30 تذكرة ببيانات وهمية
        // هتقوم بإنشاء العملاء (Customers) والوكلاء (Agents) المرتبطين بها تلقائياً
        // عن طريق الـ Factories اللي أنشأناها
        Ticket::factory(30)->create();
    }
}