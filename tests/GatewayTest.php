<?php

namespace Tests;

use App\Services\AuthorService;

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
        $this->app->instance(AuthorService::class, $authors);

        $this->get('/authors', ['Authorization' => 'Bearer ' . self::KEY]);

        $this->assertResponseOk();
        $this->seeJson(['name' => 'Gabriel']);
    }
}
