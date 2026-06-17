<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ToolController extends Controller
{
    /**
     * Show tools by category
     */
    public function category(string $category)
    {
        $tools = collect(config('tools.tools', []))
            ->where('category', $category)
            ->values();

        return view('pages.tools', [
            'tools' => $tools,
            'category' => $category,
            'categories' => config('tools.categories', []),
        ]);
    }

    /**
     * Show a specific tool
     */
    public function show(string $slug)
    {
        $tools = collect(config('tools.tools', []));
        
        // Find tool by slug
        $tool = $tools->firstWhere('slug', $slug);
        
        // If not found by slug, try by name
        if (!$tool) {
            $tool = $tools->firstWhere(function ($item) use ($slug) {
                return Str::slug($item['name']) === $slug;
            });
        }

        if (!$tool) {
            abort(404, 'Tool not found');
        }

        return view('pages.tools.tool-detail', [
            'tool' => $tool,
        ]);
    }
}