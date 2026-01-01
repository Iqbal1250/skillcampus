<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Module;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===== USERS =====
        $admin = User::create([
            'full_name' => 'Admin SkillCampus',
            'email' => 'admin@skillcampus.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $tutor = User::create([
            'full_name' => 'Tutor Example',
            'email' => 'tutor@skillcampus.test',
            'password' => bcrypt('password'),
            'role' => 'tutor',
        ]);

        $student = User::create([
            'full_name' => 'Student Example',
            'email' => 'student1@skillcampus.test',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        // ===== CATEGORIES =====
        $catProgramming = Category::create(['category_name' => 'Programming']);
        $catDesign = Category::create(['category_name' => 'Design']);

        // ===== COURSES =====
        $courseLaravel = Course::create([
            'title' => 'Laravel 12 for Beginners',
            'category_id' => $catProgramming->id,
            'description' => 'Belajar Laravel 12 dari dasar hingga mahir. Materi mencakup instalasi, routing, controller, model, database, dan deployment.',
            'tutor_id' => $tutor->id,
            'difficulty_level' => 'Beginner',
        ]);

        $courseDesign = Course::create([
            'title' => 'UI/UX Design Fundamentals',
            'category_id' => $catDesign->id,
            'description' => 'Belajar prinsip dasar UI/UX design, termasuk wireframing, prototyping, dan desain interaksi.',
            'tutor_id' => $tutor->id,
            'difficulty_level' => 'Beginner',
        ]);

        // ===== MODULES =====
        $module1 = Module::create([
            'course_id' => $courseLaravel->id,
            'title' => 'Setup Laravel Project',
            'content_url' => 'Panduan_instalasi_Laravel.mp4',
            'order_index' => 1,
        ]);

        $module2 = Module::create([
            'course_id' => $courseLaravel->id,
            'title' => 'Routing & Controller',
            'content_url' => 'Routing_dan_Controller.mp4',
            'order_index' => 2,
        ]);

        $module3 = Module::create([
            'course_id' => $courseDesign->id,
            'title' => 'Introduction to UI/UX',
            'content_url' => 'Intro_UIUX.mp4',
            'order_index' => 1,
        ]);

        $module4 = Module::create([
            'course_id' => $courseDesign->id,
            'title' => 'Wireframing & Prototyping',
            'content_url' => 'Wireframing_Prototyping.mp4',
            'order_index' => 2,
        ]);
        // ===== QUIZZES =====
Quiz::create([
    'module_id' => $module1->id,
    'course_id' => $module1->course_id,
    'title' => 'Quiz Setup Laravel',
    'description' => 'Uji pengetahuan instalasi Laravel dan konfigurasi awal project.',
    'total_questions' => 5,   // tambahkan total_questions
]);

Quiz::create([
    'module_id' => $module2->id,
    'course_id' => $module2->course_id,
    'title' => 'Quiz Routing',
    'description' => 'Uji pengetahuan tentang routing, controller, dan basic CRUD.',
    'total_questions' => 5,
]);

Quiz::create([
    'module_id' => $module3->id,
    'course_id' => $module3->course_id,
    'title' => 'Quiz Intro UI/UX',
    'description' => 'Uji pemahaman prinsip dasar UI/UX design.',
    'total_questions' => 5,
]);

Quiz::create([
    'module_id' => $module4->id,
    'course_id' => $module4->course_id,
    'title' => 'Quiz Wireframing',
    'description' => 'Uji pemahaman tentang wireframing dan prototyping.',
    'total_questions' => 5,
]);


    }
}
