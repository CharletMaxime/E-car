<?php

    namespace Controller;


    use Components\NavTabs;
    use Injector\Injector;
    use League\Plates\Engine;
    use Model\Interfaces\InterfacesManagers\IFeedBackManager;
    use Model\Interfaces\InterfacesManagers\ILessonManager;
    use Model\Interfaces\InterfacesManagers\IUserManager;

    /**
     * Class StatistiquesController
     *
     * This class handles operations related to statistics, such as displaying statistics for lessons and feedback.
     *
     * @package Controller
     */
    class StatistiquesController
    {
        private Engine $template;
        private IUserManager $userManager;
        private ILessonManager $lessonManager;
        private IFeedBackManager $feedbackManager;

        /**
         * StatistiquesController constructor.
         *
         * Initializes the template engine and managers for users, lessons, and feedback.
         */
        public function __construct()
        {
            $this -> template = new Engine('View');
            $this -> userManager = Injector ::getInstance() -> getUserManager();
            $this -> lessonManager = Injector ::getInstance() -> getLessonManager();
            $this -> feedbackManager = Injector ::getInstance() -> getFeedBackManager();

            $translator = Injector ::getInstance() -> getTranslator();
            $this -> template -> registerFunction('translate', function ($key) use ($translator)
            {
                return $translator -> translate($key);
            });
        }

        /**
         * Displays the statistics for lessons and feedback.
         *
         * This method displays the statistics for lessons and feedback, including the list of lessons and feedback.
         *
         * @return void The rendered statistics View.
         */
        public function displayStats(): void
        {
            $lessons = $this -> lessonManager -> getLessonsById($_SESSION['userData']['IDUser']);
            foreach ($lessons as $lesson)
                $lesson -> setListFeedBack($this -> feedbackManager -> getFeedBacksByLesson($lesson -> getId()));
            $lessonsArray = $this -> lessonManager -> toArray($lessons);
            $studentsArray = $this -> userManager -> toArray(
                $this -> userManager -> getApprenticesByLessons($lessons));
            $navtabs = new NavTabs($studentsArray);
            $navtabs -> setTypeChart('radar');
            $renderedNavTabs = $navtabs -> render();
            if ($_SESSION['userData']['grade'] == 'MONITOR') {
                $navtabs -> setTypeChart('genericMonitor');
                $renderedNavTabs2 = $navtabs -> render();
            }
            else {
                $navtabs -> setTypeChart('genericApprentice');
                $renderedNavTabs2 = $navtabs -> render();
            }

            echo $this -> template -> render('statsView', [
                'users' => $studentsArray,
                'lessons' => $lessonsArray,
                'navTabs' => $renderedNavTabs,
                'navTabs2' => $renderedNavTabs2
            ]);
        }


    }