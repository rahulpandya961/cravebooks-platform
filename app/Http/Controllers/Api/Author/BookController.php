<?php

namespace App\Http\Controllers\Api\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\Author\StoreBookRequest;
use App\Http\Requests\Author\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookController extends Controller
{
    public function __construct(private readonly BookService $bookService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->boolean('all') ? null : 10;
        return BookResource::collection($this->bookService->getAuthorBooks($request->user(), $perPage));
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = $this->bookService->createBook(
            $request->user(),
            $request->validated(),
            $request->file('cover_image')
        );

        return response()->json([
            'message'   => 'Book created successfully.',
            'data'      => new BookResource($book),
        ], 201);
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        abort_if($book->user_id !== $request->user()->id, 403, 'Unauthorized.');

        $updated = $this->bookService->updateBook(
            $book,
            $request->validated(),
            $request->file('cover_image')
        );

        return response()->json([
            'message'   => 'Book updated successfully.',
            'data'      => new BookResource($updated),
        ]);
    }

    public function destroy(Request $request, Book $book): JsonResponse
    {
        abort_if($book->user_id !== $request->user()->id, 403, 'Unauthorized.');

        $this->bookService->deleteBook($book);
        return response()->json(['message' => 'Book deleted successfully.']);
    }
}