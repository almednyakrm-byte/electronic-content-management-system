<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CommentsController;
use App\Repository\CommentsRepository;
use App\Entity\Comments;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testتعليقات extends TestCase
{
    private $commentsController;
    private $commentsRepository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->commentsRepository = $this->createMock(CommentsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->commentsController = new CommentsController($this->commentsRepository, $this->entityManager);
    }

    public function testGetComments()
    {
        $comments = [
            new Comments(),
            new Comments(),
        ];

        $this->commentsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($comments);

        $response = $this->commentsController->getComments();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($comments), $response->getContent());
    }

    public function testGetComment()
    {
        $comment = new Comments();

        $this->commentsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($comment);

        $response = $this->commentsController->getComment(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($comment), $response->getContent());
    }

    public function testCreateComment()
    {
        $comment = new Comments();

        $this->commentsRepository->expects($this->once())
            ->method('save')
            ->with($comment)
            ->willReturn($comment);

        $request = new Request();
        $request->request->set('title', 'Test Comment');
        $request->request->set('content', 'This is a test comment');

        $response = $this->commentsController->createComment($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($comment), $response->getContent());
    }

    public function testUpdateComment()
    {
        $comment = new Comments();

        $this->commentsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($comment);

        $this->commentsRepository->expects($this->once())
            ->method('save')
            ->with($comment)
            ->willReturn($comment);

        $request = new Request();
        $request->request->set('title', 'Updated Test Comment');
        $request->request->set('content', 'This is an updated test comment');

        $response = $this->commentsController->updateComment(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($comment), $response->getContent());
    }

    public function testDeleteComment()
    {
        $comment = new Comments();

        $this->commentsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($comment);

        $this->commentsRepository->expects($this->once())
            ->method('remove')
            ->with($comment);

        $response = $this->commentsController->deleteComment(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteCommentNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->commentsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->commentsController->deleteComment(1);
    }
}