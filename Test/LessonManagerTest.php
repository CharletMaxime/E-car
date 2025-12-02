<?php

    namespace Test;

    require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
    require_once('../Model/Manager/FeedBackManager.php');
    require_once('../Model/DAO/FeedBackDAO.php');
    require_once('../Model/Entities/Lesson.php');
    require_once('../Model/Entities/FeedBack.php');
    require_once('../Model/Interfaces/InterfacesManagers/IFeedBackManager.php');
    require_once('../Injector/Injector.php');
    require_once('../Model/Enum/Skills.php');
    require_once('../Model/Enum/Qualification.php');
    require_once('../Framework/Database/Database.php');
    require_once('../Config/dev.ini'); // dev.ini qui pourrait se servir de la bdd ou du fichier destiné à tester

    use DateTime;
    use Model\Entities\Lesson;
    use Model\enum\Qualification;
    use Model\enum\Skills;
    use Model\Interfaces\InterfacesDAO\ILessonDAO;
    use Model\Interfaces\InterfacesManagers\IFeedBackManager;
    use Model\Manager\LessonManager;
    use PHPUnit\Framework\MockObject\MockObject;
    use PHPUnit\Framework\TestCase;

    class LessonManagerTest extends TestCase
    {
        private LessonManager $lessonManager;
        private MockObject $lessonDAOMock;
        private MockObject $feedbackManagerMock;

        public function testDelete(): void
        {
            $lessonId = 1;

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('delete')
                                   -> with($lessonId);

            $this -> lessonManager -> delete($lessonId);
        }

        public function testUpdate(): void
        {
            $lesson = new Lesson(3, 101);
            $lesson -> setId(1);
            $lesson -> setCoupleSkillsNote([['skill' => Skills::SKILL_1, 'note' => Qualification::NOT_EVALUATED]]);

            $this -> feedbackManagerMock -> expects($this -> once())
                                         -> method('getFeedbacksByLesson')
                                         -> with($lesson -> getId())
                                         -> willReturn([]);

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('update')
                                   -> with($lesson);

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('deleteSkills')
                                   -> with($lesson -> getId());

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('insertSkills')
                                   -> with($lesson -> getId(), $lesson -> getCoupleSkillsNote());

            $this -> lessonManager -> update($lesson);
        }

        public function testCreateEmptyLesson(): void
        {
            $monitorId = 3;
            $apprenticeId = 101;
            $dateLesson = new DateTime();
            $feedback = 'Initial feedback';

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('create')
                                   -> with($this -> isInstanceOf(Lesson::class));

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('getLastId')
                                   -> willReturn(42);

            $mockFeedback = $this -> createMock(\Model\Entities\FeedBack::class);

            $this -> feedbackManagerMock -> expects($this -> once())
                                         -> method('createEmptyFeedback')
                                         -> with($monitorId, $dateLesson, $feedback)
                                         -> willReturn($mockFeedback);

            $this -> feedbackManagerMock -> expects($this -> once())
                                         -> method('create')
                                         -> with($mockFeedback);

            $this -> lessonManager -> createEmptyLesson($apprenticeId, $monitorId, $dateLesson, $feedback);
        }

        public function testGetLastId(): void
        {
            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('getLastId')
                                   -> willReturn(123);

            $result = $this -> lessonManager -> getLastId();

            $this -> assertEquals(123, $result);
        }

        public function testGetLessonsByMonitor(): void
        {
            $monitorId = 3;

            $expectedLessons = [
                new Lesson($monitorId, 101),
                new Lesson($monitorId, 102),
            ];

            $this -> lessonDAOMock -> expects($this -> once())
                                   -> method('getLessonsByUser')
                                   -> with($monitorId)
                                   -> willReturn($expectedLessons);

            $result = $this -> lessonManager -> getLessonsById($monitorId);

            $this -> assertSame($expectedLessons, $result);
        }

        protected function setUp(): void
        {
            $this -> lessonDAOMock = $this -> createMock(ILessonDAO::class);
            $this -> feedbackManagerMock = $this -> createMock(IFeedBackManager::class);

            $this -> lessonManager = new LessonManager($this -> lessonDAOMock, $this -> feedbackManagerMock);
        }
    }