<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Note;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Discussion;
use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@studybuddy.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create Student Users
        $student1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@studybuddy.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $student2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@studybuddy.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        // Create Courses
        $course1 = Course::create([
            'title' => 'Introduction to Programming',
            'description' => 'Learn the basics of programming with hands-on examples and exercises.',
            'created_by' => $admin->id,
        ]);

        $course2 = Course::create([
            'title' => 'Web Development Fundamentals',
            'description' => 'Master HTML, CSS, and JavaScript to build modern websites.',
            'created_by' => $admin->id,
        ]);

        $course3 = Course::create([
            'title' => 'Database Design',
            'description' => 'Understanding relational databases and SQL queries.',
            'created_by' => $admin->id,
        ]);

        // Create Notes
        Note::create([
            'title' => 'Variables and Data Types',
            'content' => 'Variables are containers for storing data values. In programming, we have different data types like integers, strings, floats, and booleans. Each type serves a specific purpose and has its own characteristics.',
            'course_id' => $course1->id,
            'user_id' => $admin->id,
        ]);

        Note::create([
            'title' => 'HTML Basics',
            'content' => 'HTML (HyperText Markup Language) is the standard markup language for creating web pages. It consists of elements represented by tags. Common tags include <html>, <head>, <body>, <h1>, <p>, etc.',
            'course_id' => $course2->id,
            'user_id' => $student1->id,
        ]);

        Note::create([
            'title' => 'SQL SELECT Statement',
            'content' => 'The SELECT statement is used to query data from a database. Basic syntax: SELECT column1, column2 FROM table_name WHERE condition;',
            'course_id' => $course3->id,
            'user_id' => $student2->id,
        ]);

        // Create Quizzes
        $quiz1 = Quiz::create([
            'title' => 'Programming Basics Quiz',
            'description' => 'Test your knowledge of programming fundamentals',
            'course_id' => $course1->id,
            'total_marks' => 10,
            'duration_minutes' => 15,
        ]);

        $quiz2 = Quiz::create([
            'title' => 'HTML & CSS Quiz',
            'description' => 'Test your web development skills',
            'course_id' => $course2->id,
            'total_marks' => 15,
            'duration_minutes' => 20,
        ]);

        // Create Questions
        Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'What is a variable?',
            'option_a' => 'A container for storing data',
            'option_b' => 'A type of loop',
            'option_c' => 'A function',
            'option_d' => 'A class',
            'correct_answer' => 'a',
            'marks' => 2,
        ]);

        Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Which of the following is NOT a programming language?',
            'option_a' => 'Python',
            'option_b' => 'Java',
            'option_c' => 'HTML',
            'option_d' => 'C++',
            'correct_answer' => 'c',
            'marks' => 2,
        ]);

        Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'What does HTML stand for?',
            'option_a' => 'HyperText Markup Language',
            'option_b' => 'High Transfer Machine Language',
            'option_c' => 'Home Tool Markup Language',
            'option_d' => 'Hyperlinks and Text Markup Language',
            'correct_answer' => 'a',
            'marks' => 3,
        ]);

        // Create Discussions
        $discussion1 = Discussion::create([
            'topic' => 'Best Resources for Learning Programming',
            'content' => 'What are the best online resources and books you recommend for someone just starting their programming journey?',
            'user_id' => $student1->id,
            'course_id' => $course1->id,
        ]);

        $discussion2 = Discussion::create([
            'topic' => 'Frontend vs Backend Development',
            'content' => 'What are the main differences between frontend and backend development? Which one should I focus on first?',
            'user_id' => $student2->id,
            'course_id' => $course2->id,
        ]);

        // Create Comments
        Comment::create([
            'discussion_id' => $discussion1->id,
            'user_id' => $admin->id,
            'comment' => 'I recommend starting with FreeCodeCamp and MDN documentation. They have excellent tutorials for beginners!',
        ]);

        Comment::create([
            'discussion_id' => $discussion1->id,
            'user_id' => $student2->id,
            'comment' => 'Codecademy and LeetCode are also great platforms for practicing coding problems.',
        ]);

        Comment::create([
            'discussion_id' => $discussion2->id,
            'user_id' => $admin->id,
            'comment' => 'Frontend deals with what users see (HTML, CSS, JavaScript), while backend handles server-side logic (databases, APIs). I suggest learning frontend basics first!',
        ]);
    }
}
