<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Page;
use App\Models\Post;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Program;
use App\Models\Staff;
use Illuminate\Support\Str;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@sumait.ac.tz'],
            ['name' => 'Administrator', 'password' => Hash::make('ChangeMe123!')]
        );

        // Core pages
        Page::firstOrCreate(
            ['slug' => 'about'],
            ['title' => 'About SUMAIT', 'excerpt' => 'About the university', 'body' => '<p>About page.</p>']
        );

        Page::firstOrCreate(
            ['slug' => 'admissions'],
            ['title' => 'Admissions', 'excerpt' => 'Apply to SUMAIT', 'body' => '<p>Admissions info.</p>']
        );

        // Faculty + Program
        $fs = Faculty::firstOrCreate(
            ['slug' => 'science'],
            ['name' => 'Faculty of Science', 'about' => 'The beating heart of research.']
        );

        Program::firstOrCreate(
            ['slug' => 'bsc-computer-science'],
            [
                'faculty_id' => $fs->id,
                'name' => 'BSc Computer Science',
                'award' => 'BSc',
                'overview' => 'CS program overview',
                'meta' => ['duration' => '3-4 years'],
                'is_active' => true,
            ]
        );

        // Staff
        Staff::firstOrCreate(
            ['slug' => 'dr-ali-omar'],
            [
                'first_name' => 'Ali',
                'last_name' => 'Omar',
                'title' => 'Dr.',
                'position' => 'Lecturer',
                'faculty_id' => $fs->id,
                'email' => 'ali.omar@sumait.ac.tz',
                'bio' => 'Researcher in data systems.',
            ]
        );

        // Sample News
        Post::firstOrCreate(
            ['slug' => Str::slug('Welcome to the New SUMAIT Website')],
            [
                'title' => 'Welcome to the New SUMAIT Website',
                'author_id' => $admin->id,
                'excerpt' => 'We are excited to launch our new university website.',
                'body' => '<p>We are excited to launch our new website built with Laravel & Livewire.</p>',
                'published_at' => now(),
                'meta' => ['tags' => ['announcement']],
            ]
        );

        // Sample Event
        Event::firstOrCreate(
            ['slug' => Str::slug('Orientation Day 2025')],
            [
                'title' => 'Orientation Day 2025',
                'summary' => 'Welcome event for first-year students.',
                'starts_at' => now()->addDays(14)->setTime(9, 0),
                'ends_at' => now()->addDays(14)->setTime(12, 0),
                'location' => 'Main Hall',
                'is_published' => true,
            ]
        );
    }
}
