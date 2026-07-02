<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\شروحاتController;
use App\Repository\شروحاتRepository;
use App\Entity\شروحات;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testشروحات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(شروحاتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new شروحاتController($this->repository, $this->entityManager);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = ['data' => []];
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getOne($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOneNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->controller->getOne($id);
    }

    public function testCreate()
    {
        $expectedResponse = ['data' => []];
        $data = ['title' => 'Test Title'];
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(شروحات::class));
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = ['data' => []];
        $id = 1;
        $data = ['title' => 'Test Title'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->update($id, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateNotFound()
    {
        $id = 1;
        $data = ['title' => 'Test Title'];
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->controller->update($id, $data);
    }

    public function testDelete()
    {
        $expectedResponse = ['data' => []];
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($this->isInstanceOf(شروحات::class));
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->controller->delete($id);
    }
}



// App\Controller\شروحاتController.php

namespace App\Controller;

use App\Repository\شروحاتRepository;
use App\Entity\شروحات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class شروحاتController
{
    private $repository;
    private $entityManager;

    public function __construct(شروحاتRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getAll()
    {
        $data = $this->repository->findAll();
        return ['data' => $data];
    }

    public function getOne($id)
    {
        $data = $this->repository->find($id);
        if (!$data) {
            throw new NotFoundHttpException('شروحات not found');
        }
        return ['data' => $data];
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = new شروحات();
        $entity->setTitle($data['title']);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();
        return ['data' => $entity];
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('شروحات not found');
        }
        $entity->setTitle($data['title']);
        $this->entityManager->flush();
        return ['data' => $entity];
    }

    public function delete($id)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('شروحات not found');
        }
        $this->entityManager->remove($entity);
        $this->entityManager->flush();
        return ['data' => []];
    }
}



// App\Repository\شروحاتRepository.php

namespace App\Repository;

use App\Entity\شروحات;
use Doctrine\ORM\EntityManagerInterface;

class شروحاتRepository
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function findAll()
    {
        return $this->entityManager->getRepository(شروحات::class)->findAll();
    }

    public function find($id)
    {
        return $this->entityManager->getRepository(شروحات::class)->find($id);
    }
}



// App\Entity\شروحات.php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 */
class شروحات
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string")
     */
    private $title;

    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }
}