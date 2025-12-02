<?php
namespace Test;
require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
require_once('../Model/Manager/FeedBackManager.php');
require_once('../Model/DAO/FeedBackDAO.php');
require_once('../Model/Entities/FeedBack.php');
require_once('../Model/Interfaces/InterfacesManagers/IFeedBackManager.php');
require_once('../Injector/Injector.php');
require_once('../Framework/Database/Database.php');
require_once('../Config/dev.ini'); // dev.ini qui pourrait se servir de la bdd ou du fichier destiné à tester


use Model\Manager\FeedBackManager;
use Model\DAO\FeedBackDAO;
use Model\Entities\FeedBack;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use DateTime;

class FeedBackManagerTest extends TestCase
{
    private FeedBackManager $feedbackManager;
    private MockObject $feedbackDAOMock;

    protected function setUp(): void
    {
        $this->feedbackDAOMock = $this->createMock(FeedBackDAO::class);
        $this->feedbackManager = new FeedBackManager($this->feedbackDAOMock);
    }

    public function testCreate(): void
    {
        $params = [
            'idLesson' => 1,
            'content' => 'Great feedback!',
        ];

        $this->feedbackDAOMock->expects($this->once())
            ->method('create')
            ->with($this->isInstanceOf(FeedBack::class));

        $this->feedbackManager->create($params);
    }

    public function testCreateEmptyFeedBack(): void
    {
        $date = new DateTime();
        $content = 'Empty feedback content';
        $idMonitor = 5;

        $feedback = $this->feedbackManager->createEmptyFeedBack($idMonitor, $date, $content);

        $this->assertInstanceOf(FeedBack::class, $feedback);
        $this->assertEquals($idMonitor, $feedback->getIdAuthor());
        $this->assertEquals($content, $feedback->getContent());
        $this->assertEquals($date, $feedback->getDateCreation());
        $this->assertEquals($date, $feedback->getDateLastModification());
    }

    public function testUpdate(): void
    {
        $feedback = new FeedBack();
        $feedback->setId(1);
        $feedback->setContent('Updated content');

        // Vérifie que la méthode update de FeedBackDAO est appelée
        $this->feedbackDAOMock->expects($this->once())
            ->method('update')
            ->with($feedback);

        // Appelle la méthode update
        $this->feedbackManager->update($feedback);
    }


    public function testDelete(): void
    {
        $feedbackId = 1;

        // Vérifie que la méthode delete de FeedBackDAO est appelée
        $this->feedbackDAOMock->expects($this->once())
            ->method('delete')
            ->with($feedbackId);

        // Appelle la méthode delete
        $this->feedbackManager->delete($feedbackId);
    }

    public function testRead(): void
    {
        $feedback = new FeedBack();
        $feedback->setId(1);

        $this->feedbackDAOMock->expects($this->once())
            ->method('read')
            ->with(1)
            ->willReturn($feedback);

        $result = $this->feedbackManager->read(1);

        $this->assertSame($feedback, $result);
    }

    public function testGetLastId(): void
    {
        $this->feedbackDAOMock->expects($this->once())
            ->method('getLastId')
            ->willReturn(10);

        $lastId = $this->feedbackManager->getLastId();

        $this->assertEquals(10, $lastId);
    }

    public function testDeleteAllByLesson(): void
    {
        $lessonId = 101;

        $this->feedbackDAOMock->expects($this->once())
            ->method('deleteAllByLesson')
            ->with($lessonId);

        $this->feedbackManager->deleteAllByLesson($lessonId);
    }

    public function testGetFeedbacksByLesson(): void
    {
        $lessonId = 1;
        $feedbacks = [new FeedBack(), new FeedBack()];

        $this->feedbackDAOMock->expects($this->once())
            ->method('getFeedBacksByLesson')
            ->with($lessonId)
            ->willReturn($feedbacks);

        $result = $this->feedbackManager->getFeedbacksByLesson($lessonId);

        $this->assertSame($feedbacks, $result);
        $this->assertCount(2, $result);
    }
}

