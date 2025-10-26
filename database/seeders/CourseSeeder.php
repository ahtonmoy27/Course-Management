<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\ModuleContent;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample course
        $course = Course::create([
            'title' => 'Complete Web Development Bootcamp',
            'description' => 'Learn web development from scratch with HTML, CSS, JavaScript, PHP, and Laravel. This comprehensive course covers everything you need to become a full-stack web developer.',
            'category' => 'Technology',
            'difficulty_level' => 'beginner',
            'instructor_name' => 'John Doe',
            'price' => 199.99,
            'duration_hours' => 40,
            'learning_objectives' => 'By the end of this course, you will be able to build complete web applications using modern technologies and frameworks.',
            'prerequisites' => 'Basic computer knowledge and willingness to learn. No prior programming experience required.',
            'is_published' => true,
        ]);

        // Create modules
        $module1 = CourseModule::create([
            'course_id' => $course->id,
            'title' => 'HTML & CSS Fundamentals',
            'description' => 'Learn the building blocks of web development with HTML and CSS.',
            'sort_order' => 1,
            'estimated_duration_minutes' => 300,
            'is_free_preview' => true,
            'learning_outcomes' => 'Understand HTML structure, CSS styling, and responsive design principles.',
        ]);

        $module2 = CourseModule::create([
            'course_id' => $course->id,
            'title' => 'JavaScript Essentials',
            'description' => 'Master JavaScript fundamentals and DOM manipulation.',
            'sort_order' => 2,
            'estimated_duration_minutes' => 400,
            'is_free_preview' => false,
            'learning_outcomes' => 'Write interactive JavaScript code and understand modern ES6+ features.',
        ]);

        $module3 = CourseModule::create([
            'course_id' => $course->id,
            'title' => 'Backend Development with PHP & Laravel',
            'description' => 'Build robust server-side applications with PHP and Laravel framework.',
            'sort_order' => 3,
            'estimated_duration_minutes' => 600,
            'is_free_preview' => false,
            'learning_outcomes' => 'Create RESTful APIs and full-stack web applications.',
        ]);

        // Add content to Module 1
        ModuleContent::create([
            'module_id' => $module1->id,
            'title' => 'Introduction to HTML',
            'description' => 'Learn the basics of HTML markup language.',
            'content_type' => 'text',
            'content_data' => [
                'text' => 'HTML (HyperText Markup Language) is the standard markup language for creating web pages. It describes the structure of a web page using markup elements.'
            ],
            'sort_order' => 1,
            'estimated_reading_time_minutes' => 15,
            'is_mandatory' => true,
        ]);

        ModuleContent::create([
            'module_id' => $module1->id,
            'title' => 'HTML Structure Video',
            'description' => 'Watch this video to understand HTML document structure.',
            'content_type' => 'video',
            'external_url' => 'https://www.youtube.com/watch?v=example',
            'sort_order' => 2,
            'estimated_reading_time_minutes' => 20,
            'is_mandatory' => true,
        ]);

        ModuleContent::create([
            'module_id' => $module1->id,
            'title' => 'CSS Basics',
            'description' => 'Introduction to Cascading Style Sheets.',
            'content_type' => 'text',
            'content_data' => [
                'text' => 'CSS is used to style and layout web pages. It allows you to change colors, fonts, spacing, and positioning of HTML elements.'
            ],
            'sort_order' => 3,
            'estimated_reading_time_minutes' => 20,
            'is_mandatory' => true,
        ]);

        ModuleContent::create([
            'module_id' => $module1->id,
            'title' => 'MDN Web Docs Reference',
            'description' => 'External reference for HTML and CSS documentation.',
            'content_type' => 'link',
            'external_url' => 'https://developer.mozilla.org/en-US/docs/Web',
            'sort_order' => 4,
            'estimated_reading_time_minutes' => 10,
            'is_mandatory' => false,
        ]);

        // Add content to Module 2
        ModuleContent::create([
            'module_id' => $module2->id,
            'title' => 'JavaScript Variables and Data Types',
            'description' => 'Learn about JavaScript variables, data types, and basic operations.',
            'content_type' => 'text',
            'content_data' => [
                'text' => 'JavaScript variables are containers for storing data values. JavaScript has dynamic types, meaning the same variable can hold different types of data.'
            ],
            'sort_order' => 1,
            'estimated_reading_time_minutes' => 25,
            'is_mandatory' => true,
        ]);

        ModuleContent::create([
            'module_id' => $module2->id,
            'title' => 'JavaScript Quiz: Variables',
            'description' => 'Test your knowledge of JavaScript variables.',
            'content_type' => 'quiz',
            'content_data' => [
                'questions' => [
                    [
                        'question' => 'Which keyword is used to declare a variable in JavaScript?',
                        'options' => ['var', 'let', 'const', 'All of the above'],
                        'correct_answer' => 3
                    ],
                    [
                        'question' => 'What is the result of typeof null in JavaScript?',
                        'options' => ['null', 'undefined', 'object', 'boolean'],
                        'correct_answer' => 2
                    ]
                ]
            ],
            'sort_order' => 2,
            'estimated_reading_time_minutes' => 10,
            'is_mandatory' => true,
        ]);

        // Add content to Module 3
        ModuleContent::create([
            'module_id' => $module3->id,
            'title' => 'PHP Fundamentals',
            'description' => 'Learn PHP syntax and server-side programming concepts.',
            'content_type' => 'text',
            'content_data' => [
                'text' => 'PHP is a popular general-purpose scripting language that is especially suited to web development. It can be embedded into HTML and runs on the server.'
            ],
            'sort_order' => 1,
            'estimated_reading_time_minutes' => 30,
            'is_mandatory' => true,
        ]);

        ModuleContent::create([
            'module_id' => $module3->id,
            'title' => 'Laravel Project Assignment',
            'description' => 'Build a complete CRUD application using Laravel.',
            'content_type' => 'assignment',
            'content_data' => [
                'instructions' => 'Create a blog application with user authentication, post creation, editing, and deletion functionality. Include proper validation and error handling.',
                'max_score' => 100,
                'title' => 'Laravel CRUD Blog Project'
            ],
            'sort_order' => 2,
            'estimated_reading_time_minutes' => 180,
            'is_mandatory' => true,
        ]);

        // Create another sample course
        $course2 = Course::create([
            'title' => 'Digital Marketing Mastery',
            'description' => 'Master digital marketing strategies including SEO, social media marketing, content marketing, and paid advertising.',
            'category' => 'Marketing',
            'difficulty_level' => 'intermediate',
            'instructor_name' => 'Sarah Johnson',
            'price' => 149.99,
            'duration_hours' => 25,
            'learning_objectives' => 'Develop comprehensive digital marketing skills and create effective marketing campaigns.',
            'prerequisites' => 'Basic understanding of marketing concepts and social media platforms.',
            'is_published' => false,
        ]);

        $module4 = CourseModule::create([
            'course_id' => $course2->id,
            'title' => 'SEO Fundamentals',
            'description' => 'Learn search engine optimization techniques to improve website visibility.',
            'sort_order' => 1,
            'estimated_duration_minutes' => 240,
            'is_free_preview' => true,
            'learning_outcomes' => 'Optimize websites for search engines and understand keyword research.',
        ]);

        ModuleContent::create([
            'module_id' => $module4->id,
            'title' => 'What is SEO?',
            'description' => 'Introduction to Search Engine Optimization.',
            'content_type' => 'text',
            'content_data' => [
                'text' => 'SEO (Search Engine Optimization) is the practice of increasing the quantity and quality of traffic to your website through organic search engine results.'
            ],
            'sort_order' => 1,
            'estimated_reading_time_minutes' => 15,
            'is_mandatory' => true,
        ]);
    }
}
