<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\book;
use App\Models\book_issue;
use App\Models\settings;
use App\Models\User;
use Carbon\Carbon;

class CompleteTestingSeeder extends Seeder
{
    public function run()
    {
        // 1. Ensure basic system structures exist
        if (!settings::first()) {
            settings::create([
                'return_days' => '10',
                'fine' => '50'
            ]);
        }

        // 2. Generate 20 Students
        $students = [];
        for ($i = 1; $i <= 20; $i++) {
            $students[] = Student::create([
                'name' => 'Auto Student ' . $i,
                'class' => 'Class ' . rand(1, 4),
                'admission_no' => 'ADM-' . rand(10000, 99999),
                'admission_date' => Carbon::now()->subMonths(rand(1, 24)),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'parent_phone' => '07' . rand(10000000, 99999999)
            ]);
        }

        // 3. Generate 30 Books
        $books = [];
        for ($i = 1; $i <= 30; $i++) {
            $books[] = book::create([
                'book_name' => 'Testing Book ' . $i,
                'book_number' => 'BK-' . rand(1000, 9999) . '-' . $i,
                'status' => 'Available',
                'subject' => 'Science',
                'edition' => rand(1, 5) . 'th Edition'
            ]);
        }

        // 4. Create Issue Scenarios
        // Scenario A: 5 Currently Issued, NOT delayed
        for ($i = 0; $i < 5; $i++) {
            $book = $books[$i];
            $book->status = 'Issued';
            $book->save();
            
            book_issue::create([
                'student_adm_no' => $students[$i]->admission_no,
                'book_name' => $book->book_name,
                'book_number' => $book->book_number,
                'issue_date' => Carbon::now()->subDays(2),
                'return_date' => Carbon::now()->addDays(8),
                'issue_status' => 'N',
                'actual_return_date' => null
            ]);
        }

        // Scenario B: 5 Currently Issued, DELAYED (Trigger Fines)
        for ($i = 5; $i < 10; $i++) {
            $book = $books[$i];
            $book->status = 'Issued';
            $book->save();
            
            book_issue::create([
                'student_adm_no' => $students[$i]->admission_no,
                'book_name' => $book->book_name,
                'book_number' => $book->book_number,
                'issue_date' => Carbon::now()->subDays(20),
                'return_date' => Carbon::now()->subDays(10), // 10 days late!
                'issue_status' => 'N',
                'actual_return_date' => null
            ]);
        }

        // Scenario C: 5 Historically Returned properly (No fines)
        for ($i = 10; $i < 15; $i++) {
            book_issue::create([
                'student_adm_no' => $students[$i]->admission_no,
                'book_name' => $books[$i]->book_name,
                'book_number' => $books[$i]->book_number,
                'issue_date' => Carbon::now()->subDays(30),
                'return_date' => Carbon::now()->subDays(20),
                'issue_status' => 'Y',
                'actual_return_date' => Carbon::now()->subDays(22) // Returned 2 days early!
            ]);
        }

        // Scenario D: 5 Historically Returned LATE (Triggers historical fines)
        for ($i = 15; $i < 20; $i++) {
            book_issue::create([
                'student_adm_no' => $students[$i]->admission_no,
                'book_name' => $books[$i]->book_name,
                'book_number' => $books[$i]->book_number,
                'issue_date' => Carbon::now()->subDays(40),
                'return_date' => Carbon::now()->subDays(30),
                'issue_status' => 'Y',
                'actual_return_date' => Carbon::now()->subDays(25) // Returned 5 days late!
            ]);
        }

        echo "Seeding completed flawlessly with all combinations! \n";
    }
}
