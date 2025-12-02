<?php

    namespace Controller;

    use Components\FeedbackList;
    use Components\LessonOptions;
    use Components\SkillsList;
    use Components\UserOptions;
    use Exception;
    use Injector\Injector;
    use League\Plates\Engine;
    use Model\Entities\Lesson;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesManagers\IFeedBackManager;
    use Model\Interfaces\InterfacesManagers\ILessonManager;
    use Model\Interfaces\InterfacesManagers\IMonitorManager;
    use Model\Interfaces\InterfacesManagers\INotificationManager;
    use Model\Interfaces\InterfacesManagers\IUserManager;

    /**
     * Class LessonController
     *
     * This class handles operations related to lessons, such as displaying lesson windows,
     * creating and updating lessons, and generating lists of apprentices and lessons.
     *
     * @access Public
     * @package Controller
     */
    class LessonController
    {
        private Engine $template;
        private ILessonManager $lessonManager;
        private IUserManager $userManager;
        private IMonitorManager $monitorManager;
        private IFeedBackManager $feedbackManager;
        private INotificationManager $notificationManager;

        /**
         * LessonController constructor.
         *
         * Initializes the template engine and managers for lessons, apprentices, users, home, and monitors.
         */
        public function __construct()
        {

            $this->template = new Engine('View');
            $this->lessonManager = Injector::getInstance()->getLessonManager();
            $this->userManager = Injector::getInstance()->getUserManager();
            $this->monitorManager = Injector::getInstance()->getMonitorManager();
            $this->feedbackManager = Injector::getInstance()->getFeedBackManager();
            $this->notificationManager = Injector::getInstance()->getNotificationManager();

            $translator = Injector::getInstance()->getTranslator();
            $this->template->registerFunction('translate', function ($key) use ($translator)
            {
                return $translator->translate($key);
            });
        }

        /**
         * Display the Add Lesson View.
         *
         * This method renders the Add Lesson View with a list of apprentices.
         *
         * @access Public
         * @return void
         */
        public function displayAddLesson(): void
        {
            $apprentices = $this->userManager->getAllByGrade(UserGrade::APPRENTICE);
            $apprenticeOptions = new UserOptions($apprentices);

            echo $this->template->render('AddLessonWindow', [
                'listUsers' => $apprenticeOptions->render()]);
        }

        /**
         * Display the Lesson Window View.
         *
         * This method renders the Lesson Window View with a list of lessons.
         *
         * @access Public
         * @param array $params The parameters for the lesson window.
         * @return void
         * @throws Exception If the lesson ID is not set.
         */
        public function displayLessonWindow(array $params): void
        {
            $lesson = null;
            $list = [];
            if (isset($params["lessonId"])) {
                $lesson = $this->lessonManager->read((int)$params["lessonId"]);
                $list = $lesson->getCoupleSkillsNote();
            }

            $listFeedback = $lesson ? new FeedbackList([
                                                           'listFeedbacks' => $this->feedbackManager->getFeedbacksByLesson(
                                                               $lesson->getId()),
                                                           'apprentices' => $this->userManager->getAllByGrade(
                                                               UserGrade::APPRENTICE),
                                                           'monitors' => $this->userManager->getAllByGrade(
                                                               UserGrade::MONITOR)
                                                       ]):'';

            $listLessons = new LessonOptions(
                [
                    'lessons' => $this->lessonManager->getLessonsById($_SESSION['userData']['IDUser']),
                    'apprentices' => $this->userManager->getAllByGrade(
                        UserGrade::APPRENTICE)
                ]);

            echo $this->template->render('LessonWindow', [
                'listLessons' => $listLessons->render(),
                'list' => $list,
                'listFeedBack' => $listFeedback ? $listFeedback->render():''
            ]);
        }

        /**
         * Handle the case of a route who needs to get information about a lesson with an id.
         *
         * @param int $lessonId The id of the lesson.
         * @return Lesson|null The lesson that has the id or null if the lesson does not exist.
         */
        public function read(int $lessonId): ?Lesson
        {
            return $this->lessonManager->read($lessonId);
        }

        /**
         * Create a new lesson.
         *
         * This method creates a new lesson using the provided data and then redirects to the home View.
         *
         * @access Public
         * @param array $data The data for the new lesson.
         * @return void
         */
        public function createLesson(array $data): void
        {
            $this->lessonManager->createLesson($data);
        }

        /**
         * Update an existing lesson.
         *
         * This method updates an existing lesson using the provided data and then redirects to the home View.
         *
         * @access Public
         * @param array $data The data for the lesson update.
         * @return void
         */
        public function updateLesson(array $data): void
        {
            $lesson = $this->lessonManager->read((int)$data['hiddenLessonId']);

            $evaluatedSkills = $data['skills'];
            $skillsToUpdate = [];
            foreach ($evaluatedSkills as $skillId => $noteValue) {
                $skill = $this->lessonManager->getNameSkillWithID((int)$skillId);
                $note = $this->lessonManager->getQualificationWithInt((int)$noteValue);
                $skillsToUpdate[] = ['skill' => $skill, 'note' => $note];
            }
            $lesson->setCoupleSkillsNote($skillsToUpdate);

            $this->lessonManager->update($lesson);

        }

        /**
         * Display the Lesson Dashboard View.
         *
         * This method renders the Lesson Dashboard View with the necessary data, including the monitor's name,
         * lesson date, apprentice's name, and a list of skills.
         *
         * @access Public
         * @param int $idLesson The ID of the lesson.
         * @return void
         * @throws Exception If the lesson ID is not set.
         */
        public function displayLessonDashboard(int $idLesson): void
        {
            $lesson = $this->lessonManager->read($idLesson);
            $skills = $lesson->getCoupleSkillsNote();
            $skillsList = new SkillsList(['skills' => $skills]);
            $apprentice = $this->userManager->read($lesson->getIdApprentice());
            $apprenticeName = $apprentice->getLastName() . ' ' . $apprentice->getFirstName();

            $listFeedback = new FeedbackList
            (
                [
                    'listFeedbacks' => $this->feedbackManager->getFeedbacksByLesson(
                        $idLesson),
                    'apprentices' => $this->userManager->getAllByGrade(
                        UserGrade::APPRENTICE),
                    'monitors' => $this->userManager->getAllByGrade(UserGrade::MONITOR)
                ]);

            echo $this->template->render(
                'LessonDashboard',
                [
                    'monitorName' => $this->monitorManager->read($lesson->getIdMonitor())->getLastName() . ' ' .
                        $this->monitorManager->read($lesson->getIdMonitor())->getFirstName(),
                    'apprenticeName' => $apprenticeName,
                    'date' => $lesson->getStartDate()->format('Y-m-d'),
                    'skillsList' => $skillsList->render(),
                    'feedback' => $listFeedback->render()
                ]
            );
        }

        /**
         * Controls the deletion of a lesson.
         *
         * @param string $lessonId
         * @return void
         */
        public function deleteLesson(string $lessonId): void
        {
            $this->feedbackManager->deleteAllByLesson($lessonId);
            $this->notificationManager->deleteAllByLesson($lessonId);
            $this->lessonManager->delete($lessonId);
        }

        /**
         * Add feedback to a lesson.
         *
         * @param array $data The data for the feedback.
         */
        public function addFeedback(array $data): void
        {
            $this->feedbackManager->create($data);
        }

        /**
         * Get the last ID entered on the lessons table of the database.
         *
         * @return int The last ID entered on the lessons table.
         */
        public function getLastId(): int
        {
            return $this->lessonManager->getLastId();
        }
    }