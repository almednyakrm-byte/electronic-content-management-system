<?php

declare(strict_types=1);

namespace App\Tests;

use App\Controller\MواضيعController;
use App\Repository\MواضيعRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\DBAL\Driver\PDOTest\MockPDO;

class Testمواضيع extends TestCase
{
    private $mockPDO;
    private $repository;
    private $controller;

    protected function setUp(): void
    {
        $this->mockPDO = $this->createMock(MockPDO::class);
        $this->repository = new MواضيعRepository($this->mockPDO);
        $this->controller = new MواضيعController($this->repository);
    }

    public function testGetAllمواضيع(): void
    {
        $request = new Request([], [], [], [], [], [], json_encode(['id' => 1]));
        $request->setMethod('GET');
        $response = $this->controller->getAllMواضيع($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetMواضيعById(): void
    {
        $request = new Request([], [], [], [], [], [], json_encode(['id' => 1]));
        $request->setMethod('GET');
        $response = $this->controller->getMواضيعById($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateMواضيع(): void
    {
        $request = new Request([], [], [], [], [], [], json_encode(['name' => 'Test']));
        $request->setMethod('POST');
        $response = $this->controller->createMواضيع($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateMواضيع(): void
    {
        $request = new Request([], [], [], [], [], [], json_encode(['name' => 'Test']));
        $request->setMethod('PUT');
        $response = $this->controller->updateMواضيع($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteMواضيع(): void
    {
        $request = new Request([], [], [], [], [], [], json_encode(['id' => 1]));
        $request->setMethod('DELETE');
        $response = $this->controller->deleteMواضيع($request, 1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}