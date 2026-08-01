<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            ['name' => 'Computer Science', 'code' => 'CS101', 'field_of_study' => 'Technology'],
            ['name' => 'Data Science', 'code' => 'DS201', 'field_of_study' => 'Technology'],
            ['name' => 'Artificial Intelligence', 'code' => 'AI301', 'field_of_study' => 'Technology'],
            ['name' => 'Cybersecurity', 'code' => 'CYB201', 'field_of_study' => 'Technology'],
            ['name' => 'Software Engineering', 'code' => 'SWE301', 'field_of_study' => 'Technology'],
            ['name' => 'Business Administration', 'code' => 'BA101', 'field_of_study' => 'Business'],
            ['name' => 'Finance', 'code' => 'FIN201', 'field_of_study' => 'Business'],
            ['name' => 'Marketing', 'code' => 'MKT301', 'field_of_study' => 'Business'],
            ['name' => 'Accounting', 'code' => 'ACC101', 'field_of_study' => 'Business'],
            ['name' => 'Human Resource Management', 'code' => 'HRM201', 'field_of_study' => 'Business'],
            ['name' => 'Medicine', 'code' => 'MED101', 'field_of_study' => 'Healthcare'],
            ['name' => 'Nursing', 'code' => 'NUR201', 'field_of_study' => 'Healthcare'],
            ['name' => 'Pharmacy', 'code' => 'PHM201', 'field_of_study' => 'Healthcare'],
            ['name' => 'Public Health', 'code' => 'PBH101', 'field_of_study' => 'Healthcare'],
            ['name' => 'Engineering', 'code' => 'ENG101', 'field_of_study' => 'Engineering'],
            ['name' => 'Mechanical Engineering', 'code' => 'MECH201', 'field_of_study' => 'Engineering'],
            ['name' => 'Civil Engineering', 'code' => 'CIV301', 'field_of_study' => 'Engineering'],
            ['name' => 'Electrical Engineering', 'code' => 'EE201', 'field_of_study' => 'Engineering'],
            ['name' => 'Law', 'code' => 'LAW101', 'field_of_study' => 'Law'],
            ['name' => 'International Law', 'code' => 'ILW301', 'field_of_study' => 'Law'],
            ['name' => 'Corporate Law', 'code' => 'CLW201', 'field_of_study' => 'Law'],
            ['name' => 'Education', 'code' => 'EDU101', 'field_of_study' => 'Education'],
            ['name' => 'Curriculum and Instruction', 'code' => 'EDC201', 'field_of_study' => 'Education'],
            ['name' => 'Educational Leadership', 'code' => 'EDL301', 'field_of_study' => 'Education'],
            ['name' => 'Psychology', 'code' => 'PSY101', 'field_of_study' => 'Social Sciences'],
            ['name' => 'Economics', 'code' => 'ECO101', 'field_of_study' => 'Social Sciences'],
            ['name' => 'Sociology', 'code' => 'SOC101', 'field_of_study' => 'Social Sciences'],
            ['name' => 'Political Science', 'code' => 'POL101', 'field_of_study' => 'Social Sciences'],
            ['name' => 'Environmental Science', 'code' => 'ENV101', 'field_of_study' => 'Sciences'],
            ['name' => 'Biotechnology', 'code' => 'BIO201', 'field_of_study' => 'Sciences'],
            ['name' => 'Chemistry', 'code' => 'CHM101', 'field_of_study' => 'Sciences'],
            ['name' => 'Physics', 'code' => 'PHY101', 'field_of_study' => 'Sciences'],
            ['name' => 'Graphic Design', 'code' => 'ART101', 'field_of_study' => 'Arts and Humanities'],
            ['name' => 'Architecture', 'code' => 'ARC101', 'field_of_study' => 'Arts and Humanities'],
            ['name' => 'History', 'code' => 'HIS101', 'field_of_study' => 'Arts and Humanities'],
            ['name' => 'English Literature', 'code' => 'ENG201', 'field_of_study' => 'Arts and Humanities'],
        ];

        
        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}