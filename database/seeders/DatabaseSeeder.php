<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;
use App\Models\University;
use App\Models\Country;
use App\Models\Course;
use App\Models\Setting;
use App\Models\Application;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed countries
        $this->call(CountrySeeder::class);
        
        // Seed courses
        $this->call(CourseSeeder::class);
        
        // Seed settings with defaults
        $this->call(SettingSeeder::class);
        
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@scholarship.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now()
        ]);

        // Create sample universities
        $universities = [
            [
                'name' => 'Harvard University',
                'email' => 'harvard@scholarship.com',
                'country' => 'US',
                'city' => 'Cambridge',
                'website' => 'https://www.harvard.edu'
            ],
            [
                'name' => 'Stanford University',
                'email' => 'stanford@scholarship.com',
                'country' => 'US',
                'city' => 'Stanford',
                'website' => 'https://www.stanford.edu'
            ],
            [
                'name' => 'University of Cambridge',
                'email' => 'cambridge@scholarship.com',
                'country' => 'UK',
                'city' => 'Cambridge',
                'website' => 'https://www.cam.ac.uk'
            ]
        ];

        foreach ($universities as $uni) {
            $user = User::create([
                'name' => $uni['name'],
                'email' => $uni['email'],
                'password' => Hash::make('password'),
                'role' => 'university',
                'is_active' => true,
                'email_verified_at' => now()
            ]);

            University::create([
                'user_id' => $user->id,
                'university_name' => $uni['name'],
                'country' => $uni['country'],
                'city' => $uni['city'],
                'website' => $uni['website']
            ]);
        }

        // Create sample students with diverse backgrounds
        $studentData = [
            ['name' => 'Alice Johnson', 'nationality' => 'US', 'residence' => 'US', 'academic' => 'bachelor', 'field' => 'Computer Science', 'gpa' => 3.8, 'lang' => ['english', 'spanish'], 'countries' => ['US', 'UK', 'CA']],
            ['name' => 'Bob Smith', 'nationality' => 'GB', 'residence' => 'UK', 'academic' => 'master', 'field' => 'Engineering', 'gpa' => 3.5, 'lang' => ['english', 'french'], 'countries' => ['UK', 'FR', 'DE']],
            ['name' => 'Clara Ndi', 'nationality' => 'CM', 'residence' => 'CM', 'academic' => 'phd', 'field' => 'Medicine', 'gpa' => 3.9, 'lang' => ['english', 'french'], 'countries' => ['US', 'UK', 'CA']],
            ['name' => 'David Kim', 'nationality' => 'KR', 'residence' => 'KR', 'academic' => 'master', 'field' => 'Data Science', 'gpa' => 3.7, 'lang' => ['korean', 'english'], 'countries' => ['US', 'KR', 'JP']],
            ['name' => 'Elena Garcia', 'nationality' => 'ES', 'residence' => 'ES', 'academic' => 'bachelor', 'field' => 'Law', 'gpa' => 3.6, 'lang' => ['spanish', 'english'], 'countries' => ['ES', 'UK', 'FR']],
            ['name' => 'Felix Mueller', 'nationality' => 'DE', 'residence' => 'DE', 'academic' => 'phd', 'field' => 'Engineering', 'gpa' => 3.4, 'lang' => ['german', 'english'], 'countries' => ['DE', 'CH', 'US']],
            ['name' => 'Grace Wang', 'nationality' => 'CN', 'residence' => 'CN', 'academic' => 'master', 'field' => 'Business', 'gpa' => 3.8, 'lang' => ['mandarin', 'english'], 'countries' => ['US', 'UK', 'CA']],
            ['name' => 'Hassan Ali', 'nationality' => 'MA', 'residence' => 'MA', 'academic' => 'bachelor', 'field' => 'Computer Science', 'gpa' => 3.3, 'lang' => ['arabic', 'french'], 'countries' => ['FR', 'CA', 'US']],
            ['name' => 'Isabel Silva', 'nationality' => 'BR', 'residence' => 'BR', 'academic' => 'master', 'field' => 'Education', 'gpa' => 3.9, 'lang' => ['portuguese', 'spanish'], 'countries' => ['US', 'PT', 'ES']],
            ['name' => 'James Brown', 'nationality' => 'US', 'residence' => 'US', 'academic' => 'phd', 'field' => 'Psychology', 'gpa' => 3.7, 'lang' => ['english'], 'countries' => ['US', 'UK']],
            ['name' => 'Katherine Lee', 'nationality' => 'CA', 'residence' => 'CA', 'academic' => 'bachelor', 'field' => 'Environmental Science', 'gpa' => 3.6, 'lang' => ['english', 'french'], 'countries' => ['CA', 'US', 'AU']],
            ['name' => 'Lucas Martin', 'nationality' => 'FR', 'residence' => 'FR', 'academic' => 'master', 'field' => 'Engineering', 'gpa' => 3.5, 'lang' => ['french', 'english'], 'countries' => ['FR', 'CA', 'CH']],
            ['name' => 'Maria Santos', 'nationality' => 'PT', 'residence' => 'PT', 'academic' => 'phd', 'field' => 'Medicine', 'gpa' => 3.8, 'lang' => ['portuguese', 'english'], 'countries' => ['PT', 'UK', 'US']],
            ['name' => 'Noah Okafor', 'nationality' => 'NG', 'residence' => 'NG', 'academic' => 'bachelor', 'field' => 'Computer Science', 'gpa' => 3.4, 'lang' => ['english'], 'countries' => ['US', 'UK', 'CA']],
            ['name' => 'Olivia Patel', 'nationality' => 'IN', 'residence' => 'IN', 'academic' => 'master', 'field' => 'Business', 'gpa' => 3.9, 'lang' => ['hindi', 'english'], 'countries' => ['US', 'UK', 'AU']],
            ['name' => 'Pierre Dubois', 'nationality' => 'FR', 'residence' => 'FR', 'academic' => 'phd', 'field' => 'Engineering', 'gpa' => 3.7, 'lang' => ['french', 'english', 'german'], 'countries' => ['FR', 'DE', 'CH']],
            ['name' => 'Quinn Taylor', 'nationality' => 'US', 'residence' => 'US', 'academic' => 'bachelor', 'field' => 'Engineering', 'gpa' => 3.5, 'lang' => ['english', 'japanese'], 'countries' => ['US', 'JP', 'KR']],
            ['name' => 'Rosa Mendez', 'nationality' => 'CO', 'residence' => 'CO', 'academic' => 'master', 'field' => 'Law', 'gpa' => 3.6, 'lang' => ['spanish', 'english'], 'countries' => ['ES', 'US', 'MX']],
            ['name' => 'Samuel Cohen', 'nationality' => 'IL', 'residence' => 'IL', 'academic' => 'phd', 'field' => 'Data Science', 'gpa' => 3.8, 'lang' => ['hebrew', 'english'], 'countries' => ['US', 'IL', 'UK']],
            ['name' => 'Tina Zhang', 'nationality' => 'CN', 'residence' => 'CN', 'academic' => 'bachelor', 'field' => 'Computer Science', 'gpa' => 3.9, 'lang' => ['mandarin', 'english'], 'countries' => ['US', 'CA', 'AU']],
        ];

        foreach ($studentData as $i => $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => "student" . ($i + 1) . "@scholarship.com",
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
                'email_verified_at' => now()
            ]);

            Student::create([
                'user_id' => $user->id,
                'first_name' => explode(' ', $data['name'])[0],
                'last_name' => explode(' ', $data['name'])[1] ?? '',
                'date_of_birth' => now()->subYears(rand(18, 35)),
                'nationality' => $data['nationality'],
                'country_of_residence' => $data['residence'],
                'phone_number' => '+1' . rand(2000000000, 9999999999),
                'address' => "Sample Address for {$data['name']}",
                'academic_level' => $data['academic'],
                'field_of_study' => $data['field'],
                'institution_name' => "University of " . $data['residence'],
                'gpa' => $data['gpa'],
                'languages_spoken' => $data['lang'],
                'preferred_countries' => $data['countries'],
            ]);
        }

        // Seed university-course relationships
        $this->call(UniversitySeeder::class);

        // Seed sample applications
        $this->call(ApplicationSeeder::class);

        $this->command->info('All seeders executed successfully!');
        $this->command->info('Admin: admin@scholarship.com / password');
        $this->command->info('Universities: harvard|stanford|cambridge@scholarship.com / password');
        $this->command->info('Students: student1@scholarship.com through student20@scholarship.com / password');
    }
}
