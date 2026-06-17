<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Url;

class ToolGrid extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'cat', except: 'all')]
    public string $category = 'all';

    #[Url(except: 'grid')]
    public string $view = 'grid';

    public int $perPage = 9;
    public int $loaded = 9;

    public function updatedSearch(): void
    {
        $this->loaded = $this->perPage;
    }

    public function updatedCategory(): void
    {
        $this->loaded = $this->perPage;
    }

    public function setCategory(string $cat): void
    {
        $this->category = $cat;
        $this->loaded = $this->perPage;
    }

    public function setView(string $v): void
    {
        $this->view = in_array($v, ['grid', 'list']) ? $v : 'grid';
    }

    public function loadMore(): void
    {
        $this->loaded += $this->perPage;
    }

    public function render()
    {
        $all = collect(config('tools.tools', []));

        $filtered = $all
            ->when($this->category !== 'all', function ($c) {
                return $c->where('category', $this->category);
            })
            ->when($this->search !== '', function ($c) {
                $q = mb_strtolower($this->search);
                return $c->filter(function ($t) use ($q) {
                    return str_contains(mb_strtolower($t['name'] ?? ''), $q) ||
                           str_contains(mb_strtolower($t['description'] ?? ''), $q);
                });
            })
            ->values();

        // Format categories properly for the view
        $categories = $this->formatCategories($all);

        return view('livewire.tool-grid', [
            'tools' => $filtered->take($this->loaded),
            'total' => $filtered->count(),
            'categories' => $categories,
            'hasMore' => $filtered->count() > $this->loaded,
        ]);
    }

    private function formatCategories($allTools)
    {
        // Get base categories from config
        $baseCategories = config('tools.categories', [
            'developer' => 'Developer',
            'designer' => 'Designer',
            'converter' => 'Converter',
            'formatter' => 'Formatter',
            'generator' => 'Generator',
            'calculator' => 'Calculator',
        ]);

        $icons = [
            'developer' => ['icon' => 'fa-code', 'color' => 'text-blue-600'],
            'designer' => ['icon' => 'fa-palette', 'color' => 'text-pink-600'],
            'converter' => ['icon' => 'fa-exchange-alt', 'color' => 'text-teal-600'],
            'formatter' => ['icon' => 'fa-edit', 'color' => 'text-amber-600'],
            'generator' => ['icon' => 'fa-cog', 'color' => 'text-purple-600'],
            'calculator' => ['icon' => 'fa-calculator', 'color' => 'text-red-600'],
        ];

        $categories = [];

        foreach ($baseCategories as $slug => $name) {
            $count = $allTools->where('category', $slug)->count();
            $categories[$slug] = [
                'name' => $name,
                'icon' => $icons[$slug]['icon'] ?? 'fa-folder',
                'color' => $icons[$slug]['color'] ?? 'text-gray-600',
                'count' => $count,
            ];
        }

        return $categories;
    }
}