<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BookService
{
    public function getFeaturedBooks(): Collection
    {
        return Book::with('author')->featured()->latest()->take(6)->get();
    }

    public function getAllBooks(int $perPage = 5): LengthAwarePaginator
    {
        return Book::with('author')->latest()->orderByDesc('id')->paginate($perPage);
    }

    public function getAuthorBooks(User $user, ?int $perPage = 10): Collection|LengthAwarePaginator
    {
        $query = Book::with('author')->forAuthor($user->id)->latest()->orderByDesc('id');
        return $perPage === null ? $query->get() : $query->paginate($perPage);
    }

    public function createBook(User $user, array $data, ?UploadedFile $cover = null): Book
    {
        $coverPath = $cover ? $cover->store('covers', 'public') : null;

        return $user->books()->create([
            'title' => $data['title'],
            'slug' => $this->generateUniqueSlug($data['title']),
            'description' => $data['description'],
            'price' => $data['price'],
            'cover_image' => $coverPath,
        ])->load('author');
    }

    public function updateBook(Book $book, array $data, ?UploadedFile $cover = null): Book
    {
        $payload = [
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
        ];

        if ($book->title !== $data['title']) {
            $payload['slug'] = $this->generateUniqueSlug($data['title'], $book->id);
        }

        if ($cover) {
            if ($book->cover_image && ! str_starts_with($book->cover_image, 'http')) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $payload['cover_image'] = $cover->store('covers', 'public');
        }

        $book->update($payload);

        return $book->fresh('author');
    }

    public function deleteBook(Book $book): void
    {
        $book->delete();
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Book::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}