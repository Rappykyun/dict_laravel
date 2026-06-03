<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::paginate(10);

        return view('author', compact('authors'));
    }

    public function create()
    {
        return view('author_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Author::create($request->only('name'));

        return redirect()
            ->route('authors.index')
            ->with('success', 'Author added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $author = Author::findOrFail($id);
        $author->update($request->only('name'));

        return redirect()
            ->route('authors.index')
            ->with('success', 'Author updated successfully.');
    }

    public function edit($id)
    {
        $author = Author::findOrFail($id);

        return view('author_form', compact('author'));
    }

    public function destroy($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Author deleted successfully.');
    }
}
