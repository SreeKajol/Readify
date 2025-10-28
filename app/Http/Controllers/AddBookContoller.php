<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class AddBookContoller extends Controller
{
    public function welcome(){
        return view('welcome');
    }
    public function addBook(){
        return view('add');
    }

    public function uploadBook(Request $request){
        $book = new Book;

        $book->title = $request->title;
        $book->author = $request->author;
        $book->published_date = $request->published_date;
        $book->genre = $request->genre;

        $book->save();

        return redirect('/add')->with('success', 'Book added successfully!');
    }

    public function viewBooks(){
        $books = Book::all();
        return view('view', compact('books'));
    }


    public function deleteBook($id){
        $book = Book::find($id);
        if($book){
            $book->delete();
            return redirect('/view')->with('success', 'Book deleted successfully!');
        } else {
            return redirect('/view')->with('error', 'Book not found!');
        }
    }

    public function updateBook($id){
        $book = Book::find($id);
        if($book){
            return view('update', compact('book'));
        } else {
            return redirect('/view')->with('error', 'Book not found!');
        }
    }

    public function updateBookSubmit(Request $request, $id){
        $book = Book::find($id);
        if($book){
            $book->title = $request->title;
            $book->author = $request->author;
            $book->published_date = $request->published_date;
            $book->genre = $request->genre;

            $book->save();

            return redirect('/view')->with('success', 'Book updated successfully!');
        } else {
            return redirect('/view')->with('error', 'Book not found!');
        }
    }

    public function searchBooks(Request $request){
        $search = $request->search;
        $books = Book::where('title', 'like', '%' . $search . '%')
                      ->orWhere('author', 'like', '%' . $search . '%')
                      ->orWhere('genre', 'like', '%' . $search . '%')
                      ->get();
        return view('view', compact('books'));;     
    }
}
