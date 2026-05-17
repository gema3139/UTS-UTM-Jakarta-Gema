<?php

namespace App\Controllers;

use App\Models\BookModel;

class BookController extends BaseController
{
    protected $book;

    public function __construct()
    {
        $this->book = new BookModel();
    }

    public function index()
    {
        $data['books'] = $this->book->findAll();

        return view('books/index', $data);
    }

    public function create()
    {
        return view('books/create');
    }

    public function store()
    {
        $this->book->save([
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'publisher' => $this->request->getPost('publisher'),
            'year' => $this->request->getPost('year'),
        ]);

        return redirect()->to('/books');
    }

    public function edit($id)
    {
        $data['book'] = $this->book->find($id);

        return view('books/edit', $data);
    }

    public function update($id)
    {
        $this->book->update($id, [
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'publisher' => $this->request->getPost('publisher'),
            'year' => $this->request->getPost('year'),
        ]);

        return redirect()->to('/books');
    }

    public function delete($id)
    {
        $this->book->delete($id);

        return redirect()->to('/books');
    }
}