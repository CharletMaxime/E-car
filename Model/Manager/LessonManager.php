<?php

    namespace Model\Manager;

    use DateTime;
    use Injector\Injector;
    use Model\Entities\Lesson;
    use Model\entities\Statable;
    use Model\enum\Qualification;
    use Model\enum\Skills;
    use Model\Interfaces\InterfacesDAO\ILessonDAO;
    use Model\Interfaces\InterfacesManagers\IFeedBackManager;
    use Model\Interfaces\InterfacesManagers\ILessonManager;

    /**
     * Class LessonManager
     *
     * Manages operations related to lessons.
     *
     * @package Manager
     * @access Public
     * @author Corentin Legrand/Maxence Teixeira
     */
    class LessonManager implements ILessonManager
    {
        private ILessonDAO $lessonDAO;
        private IFeedBackManager $feedBackManager;

        public function __construct(ILessonDAO $lessonDAO = null, IFeedBackManager $feedBackManager = null)
        {
            if (!$lessonDAO) {
                $this -> lessonDAO = Injector ::getInstance() -> getLessonDAO();
            }
            else {
                $this -> lessonDAO = $lessonDAO;
            }

            if (!$feedBackManager) {
                $this -> feedBackManager = Injector ::getInstance() -> getFeedBackManager();
            }
            else {
                $this -> feedBackManager = $feedBackManager;
            }
        }

        public function delete(int $id): void
        {
            $this -> lessonDAO -> delete($id);
        }

        public function createLesson(array $data): void
        {
            $monitorId = (int)$_SESSION['userData']['IDUser'];
            $lesson = new Lesson($monitorId, $data['eleve']);
            $lesson -> setStartDate(new DateTime($data['date']));
            $skills = [];
            foreach (Skills ::cases() as $skill) {
                $skills[] = ['skill' => $skill, 'note' => Qualification::NOT_EVALUATED];
            }
            $lesson -> setCoupleSkillsNote($skills);

            $this -> lessonDAO -> create($lesson);
        }

        public function createEmptyLesson(?int      $apprenticeId,
                                          ?int      $monitorId,
                                          ?DateTime $dateLesson,
                                          ?string   $feedback): void
        {
            $lesson = new Lesson($monitorId, $apprenticeId);
            $lesson -> setStartDate($dateLesson);

            $skills = [];
            foreach (Skills ::cases() as $skill)
                $skills[] = ['skill' => $skill, 'note' => Qualification::NOT_EVALUATED];

            $lesson -> setCoupleSkillsNote($skills);
            $this -> lessonDAO -> create($lesson);
            $lesson -> setId($this -> lessonDAO -> getLastId());

            $emptyFeedback = $this -> feedBackManager -> createEmptyFeedback($monitorId, $dateLesson, $feedback);
            $emptyFeedback -> setIdLesson($lesson -> getId());
            $this -> feedBackManager -> create($emptyFeedback);
        }

        public function getLastId(): int
        {
            return $this -> lessonDAO -> getLastId();
        }

        public function updateLesson(array $data): void
        {
            $lessonId = (int)$data['hiddenLessonId'];
            $evaluatedSkills = $data['skills'];
            $lesson = $this -> read($lessonId);

            $skillsToUpdate = [];
            foreach ($evaluatedSkills as $skillId => $noteValue) {
                $skill = $this -> getNameSkillWithID((int)$skillId);
                $note = $this -> getQualificationWithInt((int)$noteValue);
                $skillsToUpdate[] = ['skill' => $skill, 'note' => $note];
            }

            $newFeedback = $this -> feedBackManager -> createEmptyFeedback(
                $lesson -> getIdMonitor(),
                new DateTime(),
                ''
            );
            $newFeedback -> setIdLesson($lesson -> getId());
            $this -> feedBackManager -> create($newFeedback);
            $lesson -> setFeedBack($newFeedback);
            $lesson -> setCoupleSkillsNote($skillsToUpdate);

            $this -> update($lesson);
        }

        public function read(int $id): Lesson
        {
            return $this -> lessonDAO -> read($id);
        }

        function getNameSkillWithID(int $skillId): Skills
        {
            return match ($skillId) {
                2 => Skills::SKILL_2,
                3 => Skills::SKILL_3,
                4 => Skills::SKILL_4,
                5 => Skills::SKILL_5,
                6 => Skills::SKILL_6,
                7 => Skills::SKILL_7,
                8 => Skills::SKILL_8,
                9 => Skills::SKILL_9,
                default => Skills::SKILL_1
            };

        }

        function getQualificationWithInt(int $param): Qualification
        {
            return match ($param) {
                20 => Qualification::NOT_ACQUIRED,
                40 => Qualification::PARTIALLY_ACQUIRED,
                60 => Qualification::ALMOST_ACQUIRED,
                80 => Qualification::ACQUIRED,
                100 => Qualification::PERFECTLY_ACQUIRED,
                default => Qualification::NOT_EVALUATED
            };


        }

        public function update(Statable $lesson): void
        {
            /** @var Lesson $lesson */
            $this -> lessonDAO -> update($lesson);
            $feedbacks = $this -> feedBackManager -> getFeedbacksByLesson($lesson -> getId());
            foreach ($feedbacks as $feedback) {
                $this -> feedBackManager -> update($feedback);
            }

            $this -> lessonDAO -> deleteSkills($lesson -> getId());
            $this -> lessonDAO -> insertSkills($lesson -> getId(), $lesson -> getCoupleSkillsNote());
        }

        public function getLessonsById(int $id): array
        {
            return $this -> lessonDAO -> getLessonsByUser($id);
        }

        public function toArray(array $lessons): array
        {
            return array_map(fn($lesson) => $lesson -> toArray(), $lessons);
        }
    }