<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicBookController extends Controller
{
    public function __construct(private readonly BookService $bookService) {}

    public function featured(): AnonymousResourceCollection
    {
        return BookResource::collection($this->bookService->getFeaturedBooks());
    }

    public function index(): AnonymousResourceCollection
    {
        return BookResource::collection($this->bookService->getAllBooks(10));
    }

    public function show(Book $book): BookResource
    {
        return new BookResource($book->load('author'));
    }
}