<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class UniversitySeeder extends Seeder
{
    public function run(): void
    {
        // Attach courses to existing universities
        $universities = University::all();
        $courses = Course::all();

        if ($universities->isEmpty() || $courses->isEmpty()) {
            $this->command->warn('No universities or courses found to create pivot data. Run DatabaseSeeder first.');
            return;
        }

        // Clear existing pivot data to avoid duplicates
        DB::table('course_university')->truncate();

        // Assign courses to universities intelligently
        foreach ($universities as $university) {
            // Assign technology courses to all universities
            $techCourses = $courses->whereIn('field_of_study', ['Technology', 'Engineering']);
            $university->courses()->attach(
                $techCourses->random(min(3, $techCourses->count()))->pluck('id')->toArray()
            );

            // Assign field-specific courses based on university name
            if (str_contains($university->university_name, 'Harvard')) {
                $lawCourses = $courses->where('field_of_study', 'Law');
                $businessCourses = $courses->where('field_of_study', 'Business');
                $university->courses()->attach(
                    $lawCourses->pluck('id')->merge($businessCourses->pluck('id'))->toArray()
                );
            } elseif (str_contains($university->university_name, 'Stanford')) {
                $sciences = $courses->whereIn('field_of_study', ['Sciences', 'Social Sciences']);
                $university->courses()->attach($sciences->pluck('id')->toArray());
            } elseif (str_contains($university->university_name, 'Cambridge')) {
                $arts = $courses->where('field_of_study', 'Arts and Humanities');
                $healthcare = $courses->where('field_of_study', 'Healthcare');
                $university->courses()->attach(
                    $arts->pluck('id')->merge($healthcare->pluck('id'))->toArray()
                );
            }
        }

        // Update university programs_offered column
        foreach ($universities as $university) {
            $university->update([
                'programs_offered' => $university->courses->pluck('name')->toArray()
            ]);
        }

        $this->command->info('University-course pivot data seeded successfully.');
    }
}

