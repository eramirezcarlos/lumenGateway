<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Services\AuthorService;

class AuthorController extends Controller
{
    use ApiResponser;

    /* 
     the service to consule the author service using injection
     @var AuthorService
    */
    public $authorService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(AuthorService $authorService)
    {
        $this->authorService = $authorService;
    }

    /**
     * Return the list of authors
     * @return Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $body = $this->authorService->obtainAuthors();
        return $this->successResponse($body, $this->authorService->getLastStatusCode());
    }

    /**
     * Create one new author
     * @return Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $body = $this->authorService->createAuthor($request->all());
        return $this->successResponse($body, $this->authorService->getLastStatusCode());
    }

    /**
     * Obtains and show one author
     * @return Illuminate\Http\JsonResponse
     */
    public function show($author)
    {
        $body = $this->authorService->obtainAuthor($author);
        return $this->successResponse($body, $this->authorService->getLastStatusCode());
    }

    /**
     * Update an existing author
     * @return Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $author)
    {
        $body = $this->authorService->editAuthor($request->all(), $author);
        return $this->successResponse($body, $this->authorService->getLastStatusCode());
    }

    /**
     * Remove an existing author
     * @return Illuminate\Http\JsonResponse
     */
    public function destroy($author)
    {
        $body = $this->authorService->deleteAuthor($author);
        return $this->successResponse($body, $this->authorService->getLastStatusCode());
    }

}