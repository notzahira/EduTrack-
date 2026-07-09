<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\ParentUser;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Iep;
use App\Models\ProgressTracking;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::create([
            'admin_name' => 'School Admin',
            'email' => 'admin@edutrack.test',
            'password' => Hash::make('password'),
        ]);

        $teacher = Teacher::create([
            'teacher_name' => 'Cikgu Eiap',
            'email' => 'teacher@edutrack.test',
            'password' => Hash::make('password'),
            'phone_number' => '0123456789',
        ]);

        $parent = ParentUser::create([
            'parent_name' => 'Isa Bin Musa',
            'email' => 'parent@edutrack.test',
            'password' => Hash::make('password'),
            'phone_number' => '0129876543',
        ]);

        $class = SchoolClass::create([
            'class_name' => 'Matahari',
            'academic_year' => 2026,
            'teacher_id' => $teacher->teacher_id,
        ]);

        $student = Student::create([
            'student_name' => 'Sarah Binti Isa',
            'ic_number' => '130723100124',
            'gender' => 'Female',
            'date_of_birth' => '2013-07-23',
            'disability_type' => 'Speech Delay',
            'class_id' => $class->class_id,
            'parent_id' => $parent->parent_id,
        ]);

        $iep = Iep::create([
            'student_id' => $student->student_id,
            'teacher_id' => $teacher->teacher_id,
            'academic_goal' => 'Able to speak and spell at least 3 letter words',
            'behavioural_goal' => 'None',
            'communication_goal' => 'Improve verbal expression',
            'start_date' => '2026-05-15',
            'review_date' => '2026-06-26',
            'status' => 'Active',
        ]);

        ProgressTracking::create([
            'iep_id' => $iep->iep_id,
            'teacher_id' => $teacher->teacher_id,
            'progress_date' => '2026-05-10',
            'achievement_level' => 'Achieved',
            'remarks' => 'Spelling 3 letter word',
        ]);

        ProgressTracking::create([
            'iep_id' => $iep->iep_id,
            'teacher_id' => $teacher->teacher_id,
            'progress_date' => '2026-05-16',
            'achievement_level' => 'Achieved',
            'remarks' => 'Spelling 4 letter word',
        ]);

        ProgressTracking::create([
            'iep_id' => $iep->iep_id,
            'teacher_id' => $teacher->teacher_id,
            'progress_date' => '2026-06-04',
            'achievement_level' => 'In Progress',
            'remarks' => 'Reading book 3',
        ]);
    }
}
