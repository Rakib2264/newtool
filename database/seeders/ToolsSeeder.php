<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ToolsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Developer', 'slug' => 'developer', 'icon' => 'fa-code', 'color' => '#6366f1'],
            ['name' => 'Designer', 'slug' => 'designer', 'icon' => 'fa-palette', 'color' => '#ec4899'],
            ['name' => 'Converter', 'slug' => 'converter', 'icon' => 'fa-exchange-alt', 'color' => '#14b8a6'],
            ['name' => 'Formatter', 'slug' => 'formatter', 'icon' => 'fa-edit', 'color' => '#f59e0b'],
            ['name' => 'Generator', 'slug' => 'generator', 'icon' => 'fa-cog', 'color' => '#8b5cf6'],
            ['name' => 'Calculator', 'slug' => 'calculator', 'icon' => 'fa-calculator', 'color' => '#ef4444'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $tools = [
            ['JSON Formatter', 'Format and validate JSON data', 'developer', 'fa-code'],
            ['HTML to Markdown', 'Convert HTML to Markdown', 'converter', 'fa-html5'],
            ['CSS Minifier', 'Minify your CSS code', 'developer', 'fa-css3'],
            ['UUID Generator', 'Generate unique UUIDs', 'generator', 'fa-hashtag'],
            ['Color Converter', 'Convert colors between formats', 'designer', 'fa-palette'],
            ['Base64 Encoder', 'Encode/decode Base64', 'converter', 'fa-lock'],
            ['QR Code Generator', 'Create QR codes', 'generator', 'fa-qrcode'],
            ['Password Generator', 'Generate secure passwords', 'generator', 'fa-key'],
            ['Image Compressor', 'Compress images', 'designer', 'fa-image'],
            ['Markdown Editor', 'Write and preview markdown', 'developer', 'fa-markdown'],
            ['Timestamp Converter', 'Convert timestamps', 'converter', 'fa-clock'],
            ['Gradient Generator', 'Create CSS gradients', 'designer', 'fa-gradient'],
            ['Regex Tester', 'Test regular expressions', 'developer', 'fa-terminal'],
            ['Unit Converter', 'Convert between units', 'calculator', 'fa-ruler'],
            ['Text Counter', 'Count characters and words', 'calculator', 'fa-calculator'],
        ];

        foreach ($tools as [$name, $description, $categorySlug, $icon]) {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                Tool::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'short_description' => $description,
                    'description' => $description,
                    'icon' => $icon,
                    'is_active' => true,
                    'usage_count' => rand(100, 50000),
                    'rating' => rand(40, 49) / 10,
                    'published_at' => now(),
                ]);
            }
        }
    }
}