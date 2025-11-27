<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Category::create($request->all());

        return response("
            <script>
                alert('Categoria criada com sucesso!');
                window.location.href = '/categories';
            </script>
        ")->cookie('last_category', $request->name, 60);
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $category->update($request->all());

        return response("
            <script>
                alert('Categoria atualizada com sucesso!');
                window.location.href = '/categories';
            </script>
        ");
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response("
            <script>
                alert('Categoria excluída com sucesso!');
                window.location.href = '/categories';
            </script>
        ");
    }
}
