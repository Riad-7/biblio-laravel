<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Book;

class BookSearch extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $types = [];
    public $tags = [];
    public $sort = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'types' => ['except' => []],
        'tags' => ['except' => []],
        'sort' => ['except' => ''],
    ];

    public function mount()
    {
        $this->search = request('search', '');
        $this->category = request('category', '');
        $this->types = request('type', []);
        $this->tags = request('tags', []);
        $this->sort = request('sort', '');
    }

    public function updating($property)
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'category', 'types', 'tags', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Book::query();

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('designation', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('auteur', 'like', '%' . $search . '%');
            });
        }

        if ($this->category) {
            $query->where('categorie', $this->category);
        }

        if (!empty($this->types)) {
            $query->whereIn('type', $this->types);
        }

        if (!empty($this->tags)) {
            foreach ($this->tags as $tag) {
                $query->where('tags', 'like', '%' . trim($tag) . '%');
            }
        }

        switch ($this->sort) {
            case 'date':
                $query->latest();
                break;
            case 'price':
                $query->orderBy('prix', 'asc');
                break;
            case 'titre':
                $query->orderBy('designation', 'asc');
                break;
            default:
                $query->latest();
        }

        $categories = Book::select('categorie')
            ->distinct()
            ->whereNotNull('categorie')
            ->where('categorie', '!=', '')
            ->orderBy('categorie', 'asc')
            ->pluck('categorie');

        $allTags = Book::select('tags')
            ->whereNotNull('tags')
            ->where('tags', '!=', '')
            ->get()
            ->pluck('tags')
            ->flatMap(fn($tags) => explode(',', $tags))
            ->map(fn($tag) => trim($tag))
            ->unique()
            ->sort()
            ->values();

        return view('livewire.book-search', [
            'books' => $query->paginate(10),
            'categories' => $categories,
            'allTags' => $allTags,
        ]);
    }
}
