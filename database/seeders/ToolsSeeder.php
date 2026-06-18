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
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Each tool: [name, short_description, category_slug, icon, meta_title, meta_description]
        // meta_title / meta_description are deliberately written for search snippets:
        // action-oriented, keyword-led, under ~60 / ~155 chars respectively.
        $tools = [
            ['JSON Formatter', 'Format and validate JSON data', 'developer', 'fa-code',
                'JSON Formatter & Validator – Free Online Tool', 'Format, validate, and beautify JSON instantly in your browser. Free, no signup, works on any device.'],
            ['HTML to Markdown', 'Convert HTML to Markdown', 'converter', 'fa-html5',
                'HTML to Markdown Converter – Free Online Tool', 'Convert HTML markup to clean Markdown instantly. Paste your HTML and get Markdown output in your browser.'],
            ['CSS Minifier', 'Minify your CSS code', 'developer', 'fa-css3',
                'CSS Minifier – Compress CSS Online Free', 'Minify CSS by removing whitespace and comments to reduce file size and speed up your site. Free, instant, no signup.'],
            ['UUID Generator', 'Generate unique UUIDs', 'generator', 'fa-hashtag',
                'UUID Generator – Create Random UUIDs Online', 'Generate version 4 UUIDs instantly. Free online UUID generator with one-click copy, no registration required.'],
            ['Color Converter', 'Convert colors between HEX, RGB, and HSL formats', 'designer', 'fa-palette',
                'Color Converter – HEX, RGB, HSL Online Tool', 'Convert colors between HEX, RGB, and HSL instantly with a live preview. Free color converter, no signup needed.'],
            ['Base64 Encoder', 'Encode/decode Base64', 'converter', 'fa-lock',
                'Base64 Encoder & Decoder – Free Online Tool', 'Encode text to Base64 or decode Base64 back to text instantly in your browser. Free, fast, no signup.'],
            ['QR Code Generator', 'Create QR codes', 'generator', 'fa-qrcode',
                'QR Code Generator – Free Online Tool', 'Generate QR codes for URLs, text, and contact info instantly. Download free, no signup required.'],
            ['Password Generator', 'Generate secure passwords', 'generator', 'fa-key',
                'Password Generator – Create Strong Passwords Free', 'Generate strong, random passwords with customizable length and character types. Free, secure, instant.'],
            ['Image Compressor', 'Compress images', 'designer', 'fa-image',
                'Image Compressor – Reduce Image File Size Online', 'Compress JPG, PNG, and WebP images without losing quality. Free online image compressor, no signup.'],
            ['Markdown Editor', 'Write and preview markdown', 'developer', 'fa-markdown',
                'Markdown Editor – Live Preview Online', 'Write Markdown and see a live preview side by side. Free online Markdown editor, no account needed.'],
            ['Timestamp Converter', 'Convert timestamps', 'converter', 'fa-clock',
                'Unix Timestamp Converter – Free Online Tool', 'Convert Unix timestamps to human-readable dates and back, instantly. Free, accurate, no signup.'],
            ['Gradient Generator', 'Create CSS gradients', 'designer', 'fa-gradient',
                'CSS Gradient Generator – Free Online Tool', 'Design CSS linear and radial gradients visually and copy the code instantly. Free, no signup required.'],
            ['Regex Tester', 'Test regular expressions', 'developer', 'fa-terminal',
                'Regex Tester – Test Regular Expressions Online', 'Test and debug regular expressions against sample text instantly, with match highlighting. Free, no signup.'],
            ['Unit Converter', 'Convert between units', 'calculator', 'fa-ruler',
                'Unit Converter – Length, Weight, Temperature & More', 'Convert between units of length, weight, temperature, and more instantly. Free online unit converter.'],
            ['Text Counter', 'Count characters and words', 'calculator', 'fa-calculator',
                'Word & Character Counter – Free Online Tool', 'Count words, characters, sentences, and paragraphs in your text instantly. Free, no signup required.'],
            ['Age Calculator', 'Calculate your exact age in years, months, and days', 'calculator', 'fa-cake-candles',
                'Age Calculator – Find Your Exact Age Online', 'Calculate your exact age in years, months, and days from any date of birth. Free, instant, accurate.'],
            ['BMI Calculator', 'Calculate your Body Mass Index instantly', 'calculator', 'fa-weight-scale',
                'BMI Calculator – Check Your Body Mass Index Free', 'Calculate your BMI instantly using metric or imperial units and see your healthy weight range. Free, accurate.'],
            ['Slug Generator', 'Convert text into clean, URL-friendly slugs', 'generator', 'fa-link',
                'Slug Generator – Create URL-Friendly Slugs Free', 'Turn any text into a clean, SEO-friendly URL slug instantly. Free slug generator, no signup required.'],
        ];

        foreach ($tools as [$name, $shortDescription, $categorySlug, $icon, $metaTitle, $metaDescription]) {
            $category = Category::where('slug', $categorySlug)->first();

            if (! $category) {
                continue;
            }

            Tool::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'short_description' => $shortDescription,
                    'description' => $shortDescription,
                    'icon' => $icon,
                    'meta_title' => $metaTitle,
                    'meta_description' => $metaDescription,
                    'is_active' => true,
                    'usage_count' => $this->stableUsageCount($name),
                    'rating' => $this->stableRating($name),
                    'published_at' => now(),
                ]
            );
        }
    }

    /**
     * Deterministic "random-looking" usage count seeded from the tool name,
     * so re-running the seeder doesn't reshuffle numbers on every deploy.
     */
    private function stableUsageCount(string $name): int
    {
        $seed = crc32($name);

        return 100 + ($seed % 49901); // 100–50,000
    }

    private function stableRating(string $name): float
    {
        $seed = crc32($name . '-rating');

        return round((40 + ($seed % 10)) / 10, 1); // 4.0–4.9
    }
}