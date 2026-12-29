<?php

namespace Tests;

use App\Services\AuthorService;
use App\Services\BookService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

class GatewayTest extends TestCase
{
    private const KEY = 'test-key';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.gateway.api_key' => self::KEY]);
    }

    public function test_home_page_names_the_service(): void
    {
        $this->get('/');

        $this->assertResponseOk();
        $this->seeJson(['service' => 'Lumen Gateway']);
    }

    public function test_request_without_a_key_is_refused(): void
    {
        $this->get('/authors');
        $this->assertResponseStatus(401);

        $this->delete('/books/1');
        $this->assertResponseStatus(401);
    }

    public function test_request_with_a_wrong_key_is_refused(): void
    {
        $this->get('/authors', ['Authorization' => 'Bearer wrong']);

        $this->assertResponseStatus(401);
    }

    public function test_every_request_is_refused_when_no_key_is_configured(): void
    {
        config(['services.gateway.api_key' => null]);

        $this->get('/authors', ['Authorization' => 'Bearer ']);

        $this->assertResponseStatus(401);
    }

    public function test_request_with_the_key_reaches_the_author_service(): void
    {
        $authors = $this->createMock(AuthorService::class);
        $authors->expects($this->once())
            ->method('obtainAuthors')
            ->willReturn('{"data":[{"id":1,"name":"Gabriel"}]}');
        $authors->method('getLastStatusCode')->willReturn(200);
        $this->app->instance(AuthorService::class, $authors);

        $this->get('/authors', ['Authorization' => 'Bearer ' . self::KEY]);

        $this->assertResponseOk();
        $this->seeJson(['name' => 'Gabriel']);
    }

    public function test_author_not_found_returns_404(): void
    {
        $mock = new MockHandler([
            new Response(404, [], '{"error":"Author not found"}'),
        ]);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        $authors = new AuthorService();
        $authors->client = $client;
        $this->app->instance(AuthorService::class, $authors);

        $this->get('/authors/999', ['Authorization' => 'Bearer ' . self::KEY]);

        $this->assertResponseStatus(404);
    }

    public function test_create_author_returns_201(): void
    {
        $mock = new MockHandler([
            new Response(201, [], '{"data":{"id":1,"name":"New Author"}}'),
        ]);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        $authors = new AuthorService();
        $authors->client = $client;
        $this->app->instance(AuthorService::class, $authors);

        $this->post('/authors', ['name' => 'New Author'], ['Authorization' => 'Bearer ' . self::KEY]);

        $this->assertResponseStatus(201);
    }

    public function test_service_unavailable_returns_503(): void
    {
        config(['services.authors.base_uri' => 'http://127.0.0.1:1']);

        $this->get('/authors', ['Authorization' => 'Bearer ' . self::KEY]);

        $this->assertResponseStatus(503);
    }

    public function test_create_book_with_missing_author_returns_404(): void
    {
        $authorMock = new MockHandler([
            new Response(404, [], '{"error":"Author not found"}'),
        ]);
        $authorClient = new Client(['handler' => HandlerStack::create($authorMock)]);

        $authors = new AuthorService();
        $authors->client = $authorClient;
        $this->app->instance(AuthorService::class, $authors);

        $books = $this->createMock(BookService::class);
        $books->expects($this->never())->method('createBook');
        $this->app->instance(BookService::class, $books);

        $this->post('/books', ['title' => 'Test Book', 'author_id' => 999], ['Authorization' => 'Bearer ' . self::KEY]);

        $this->assertResponseStatus(404);
    }
}
