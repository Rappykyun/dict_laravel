<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $data = Book::paginate(10);
        // $authors = Author::pluck('name', 'id')->toArray();
        return view('books', compact('data'));
    }

    public function create()
    {

    $authors = Author::orderBy('name')->get();
        return view('books_form', compact('authors'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required',
            'author_id' => 'required',
            'genre' => 'required',
            'publication_year' => 'required',
            'imgpath' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imgPath = null;

        if ($request->hasFile('imgpath')) {
            $file = $request->file('imgpath');

            $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

            $imgPath = $file->storeAs('books', $fileName, 'public');
        }

        Book::create([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'genre' => $request->genre,
            'publication_year' => $request->publication_year,
            'img_path' => $imgPath,
        ]);

        return redirect()
            ->route('books')
            ->with('success', 'Book added successfully.');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $authors = Author::orderBy('name')->get();

        return view('books_form', compact('book', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'author_id' => 'required',
            'genre' => 'required',
            'publication_year' => 'required',
            'imgpath' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'author_id' => $request->author_id,
            'genre' => $request->genre,
            'publication_year' => $request->publication_year,
        ];

        if ($request->hasFile('imgpath')) {
            $file = $request->file('imgpath');
            $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

            $data['img_path'] = $file->storeAs('books', $fileName, 'public');
        }

        $book->update($data);

        return redirect()
            ->route('books')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy($id)
    {
        Book::findOrFail($id)->delete();

        return redirect()
            ->route('books')
            ->with('success', 'Book deleted successfully.');
    }
}
