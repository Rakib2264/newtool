<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        // Create categories
        $categories = [
            ['name' => 'Development', 'slug' => 'development'],
            ['name' => 'Design', 'slug' => 'design'],
            ['name' => 'Tools', 'slug' => 'tools'],
            ['name' => 'Tutorials', 'slug' => 'tutorials'],
            ['name' => 'News', 'slug' => 'news'],
            ['name' => 'Productivity', 'slug' => 'productivity'],
        ];

        foreach ($categories as $cat) {
            BlogCategory::create($cat);
        }

        // Create blog posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel 11',
                'content' => '<p>Laravel 11 brings exciting new features and improvements. In this article, we\'ll explore the latest updates and how to get started with your first Laravel 11 project.</p><h2>New Features</h2><ul><li>Simplified application structure</li><li>New default authentication system</li><li>Improved performance</li><li>Better developer experience</li></ul>',
                'category' => 'development',
                'excerpt' => 'Learn about the latest features in Laravel 11 and how to build your first application.',
            ],
            [
                'title' => '10 Essential Tools for Web Developers',
                'content' => '<p>As a web developer, having the right tools can significantly boost your productivity. Here are 10 essential tools that every developer should know about.</p><h2>Top Tools</h2><ul><li>VS Code - Code editor</li><li>Git - Version control</li><li>Docker - Containerization</li><li>Postman - API testing</li><li>Chrome DevTools - Debugging</li></ul>',
                'category' => 'tools',
                'excerpt' => 'Discover the must-have tools that can transform your web development workflow.',
            ],
            [
                'title' => 'Mastering CSS Grid Layout',
                'content' => '<p>CSS Grid is a powerful layout system that revolutionizes how we design web layouts. This comprehensive guide will help you master CSS Grid from basics to advanced techniques.</p><h2>Key Concepts</h2><ul><li>Grid containers and items</li><li>Grid lines and tracks</li><li>Grid areas</li><li>Responsive layouts</li></ul>',
                'category' => 'design',
                'excerpt' => 'Master CSS Grid Layout with this comprehensive guide covering everything from basics to advanced techniques.',
            ],
            [
                'title' => 'How to Build a Blog with Laravel',
                'content' => '<p>Building a blog is one of the best ways to learn Laravel. Follow this step-by-step tutorial to create your own blog from scratch.</p><h2>What You\'ll Learn</h2><ul><li>Setting up Laravel</li><li>Creating models and migrations</li><li>Building CRUD operations</li><li>Creating a beautiful frontend</li></ul>',
                'category' => 'tutorials',
                'excerpt' => 'Learn how to build a fully functional blog using Laravel framework.',
            ],
            [
                'title' => 'The Future of Web Development in 2024',
                'content' => '<p>The web development landscape is constantly evolving. In 2024, we\'re seeing some exciting trends and technologies that will shape the future of our industry.</p><h2>Trends to Watch</h2><ul><li>AI-powered development tools</li><li>WebAssembly adoption</li><li>Edge computing</li><li>Better developer experience</li></ul>',
                'category' => 'news',
                'excerpt' => 'Explore the latest trends and technologies that will shape web development in 2024.',
            ],
            [
                'title' => 'Boost Your Productivity with These Tools',
                'content' => '<p>Productivity is key to success in any profession. Here are some tools that can help you work smarter, not harder.</p><h2>Productivity Tools</h2><ul><li>Notion - Note-taking</li><li>Todoist - Task management</li><li>Slack - Communication</li><li>Clockify - Time tracking</li></ul>',
                'category' => 'productivity',
                'excerpt' => 'Discover the best productivity tools to help you work smarter and achieve more.',
            ],
        ];

        foreach ($posts as $postData) {
            $category = BlogCategory::where('slug', $postData['category'])->first();
            
            if ($category) {
                BlogPost::create([
                    'blog_category_id' => $category->id,
                    'author_id' => $admin->id,
                    'title' => $postData['title'],
                    'slug' => Str::slug($postData['title']),
                    'excerpt' => $postData['excerpt'],
                    'content' => $postData['content'],
                    'is_published' => true,
                    'published_at' => now(),
                    'views' => rand(10, 500),
                ]);
            }
        }
    }
}