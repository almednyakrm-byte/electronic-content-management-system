<?php

declare(strict_types=1);

namespace App\Tests;

use App\Controllers\منشوراتController;
use App\Models\منشورات;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Response;

class Testمنشورات extends TestCase
{
    private $controller;
    private $requestFactory;

    protected function setUp(): void
    {
        $this->controller = new منشوراتController();
        $this->requestFactory = new ServerRequestFactory();
    }

    public function testGetمنشورات()
    {
        $request = $this->requestFactory->createServerRequest('GET', '/منشورات');
        $response = $this->controller->getمنشورات($request);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostمنشور()
    {
        $request = $this->requestFactory->createServerRequest('POST', '/منشورات');
        $request = $request->withParsedBody([
            'title' => 'Test منشور',
            'content' => 'This is a test منشور',
        ]);
        $response = $this->controller->postمنشور($request);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutمنشور()
    {
        $request = $this->requestFactory->createServerRequest('PUT', '/منشورات/1');
        $request = $request->withParsedBody([
            'title' => 'Updated Test منشور',
            'content' => 'This is an updated test منشور',
        ]);
        $response = $this->controller->putمنشور($request, 1);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteمنشور()
    {
        $request = $this->requestFactory->createServerRequest('DELETE', '/منشورات/1');
        $response = $this->controller->deleteمنشور($request, 1);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }

    public function testMockedPdoGetمنشورات()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM منشورات')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->controller->setPdo($pdo);
        $request = $this->requestFactory->createServerRequest('GET', '/منشورات');
        $response = $this->controller->getمنشورات($request);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testMockedPdoPostمنشور()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO منشورات (title, content) VALUES (:title, :content)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->controller->setPdo($pdo);
        $request = $this->requestFactory->createServerRequest('POST', '/منشورات');
        $request = $request->withParsedBody([
            'title' => 'Test منشور',
            'content' => 'This is a test منشور',
        ]);
        $response = $this->controller->postمنشور($request);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testMockedPdoPutمنشور()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE منشورات SET title = :title, content = :content WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->controller->setPdo($pdo);
        $request = $this->requestFactory->createServerRequest('PUT', '/منشورات/1');
        $request = $request->withParsedBody([
            'title' => 'Updated Test منشور',
            'content' => 'This is an updated test منشور',
        ]);
        $response = $this->controller->putمنشور($request, 1);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testMockedPdoDeleteمنشور()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM منشورات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->controller->setPdo($pdo);
        $request = $this->requestFactory->createServerRequest('DELETE', '/منشورات/1');
        $response = $this->controller->deleteمنشور($request, 1);
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}