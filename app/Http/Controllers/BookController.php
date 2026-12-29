<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Traits\ConsumesExternalService;
use App\Services\BookService;
use App\Services\AuthorService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BookController extends Controller
{
    use ApiResponser;

    /**
     * The service to consume the books microservice
     * @var BookService
     */    
    public $bookService;


    /**
     * The service to consume the authors microservice
     * @var AuthorService
     */
    public $authorService;    

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(BookService $bookService, AuthorService $authorService)
    {
        $this->bookService = $bookService;
        $this->authorService = $authorService;
    }

    /**
     * Return the list of Books
     * @return Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $body = $this->bookService->obtainBooks();
        return $this->successResponse($body, $this->bookService->getLastStatusCode());
    }

    /**
     * Create one new Book
     * @return Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $authorResponse = $this->authorService->obtainAuthor($request->author_id);
        $authorStatus = $this->authorService->getLastStatusCode();

        if ($authorStatus >= 400) {
            return $this->errorMessage($authorResponse, $authorStatus);
        }

        $body = $this->bookService->createBook($request->all());
        return $this->successResponse($body, $this->bookService->getLastStatusCode());
    }

    /**
     * Obtains and show one Book
     * @return Illuminate\Http\JsonResponse
     */
    public function show($book)
    {
        $body = $this->bookService->obtainBook($book);
        return $this->successResponse($body, $this->bookService->getLastStatusCode());
    }

    /**
     * Update an existing Book
     * @return Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $book)
    {
        $body = $this->bookService->editBook($request->all(), $book);
        return $this->successResponse($body, $this->bookService->getLastStatusCode());
    }

    /**
     * Remove an existing Book
     * @return Illuminate\Http\JsonResponse
     */
    public function destroy($book)
    {
        $body = $this->bookService->deleteBook($book);
        return $this->successResponse($body, $this->bookService->getLastStatusCode());
    }


}