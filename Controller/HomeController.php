<?php

    namespace Controller;

    use Components\LessonOptions;
    use Components\NavTabs;
    use Components\UserOptions;
    use Components\WeeklyCalendar;
    use DateMalformedStringException;
    use Injector\Injector;
    use League\Plates\Engine;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesManagers\ILessonManager;
    use Model\Interfaces\InterfacesManagers\IReservationManager;
    use Model\Interfaces\InterfacesManagers\IUserManager;

    /**
     * Controller for Home View
     *
     * This class handles the logic for the home View, including rendering the home page
     * and generating a list of lessons.
     *
     * @package Controller
     */
    class HomeController
    {
        private Engine $template;
        private IUserManager $userManager;
        private ILessonManager $lessonManager;
        private IReservationManager $reservationManager;

        /**
         * HomeController constructor.
         *
         * Initializes the template engine and managers for monitors, lessons, and apprentices.
         */
        public function __construct()
        {
            $this -> template = new Engine('View');
            $this -> userManager = Injector ::getInstance() -> getUserManager();
            $this -> lessonManager = Injector ::getInstance() -> getLessonManager();
            $this -> reservationManager = Injector ::getInstance() -> getReservationManager();

            $translator = Injector ::getInstance() -> getTranslator();
            $this -> template -> registerFunction('translate', function ($key) use ($translator)
            {
                return $translator -> translate($key);
            });
        }

        /**
         * Render the home View.
         *
         * This method renders the home View with the necessary data, including the list of lessons
         * and the monitor's name.
         *
         * @param array $params An array of parameters for the home View.
         * @return void The rendered home View.
         * @throws DateMalformedStringException If the date string is malformed.
         */
        public function index(array $params): void
        {
            $users = ($this -> userManager -> getAll());
            $usersArray = $this -> userManager -> toArray($users);
            $userId = $_SESSION["userData"]["IDUser"];
            $userGrade = UserGrade ::from($_SESSION["userData"]["grade"]);
            $week = (int)($params['week'] ?? 0);
            $lessons = $this -> lessonManager -> getLessonsById($userId);
            $reservations = $this -> reservationManager -> getAllById($userId);
            $weeklyCalendar = new WeeklyCalendar(
                ['week' => $week, 'reservations' => $reservations, 'lessons' => $lessons, 'users' => $users]
            );

            if ($userGrade === UserGrade::MONITOR) {
                $apprentices = $this -> userManager -> getAllByGrade(UserGrade::APPRENTICE);
                $lessonOptions = new LessonOptions(['lessons' => $lessons, 'apprentices' => $apprentices]);
                $apprenticeOptions = new UserOptions($apprentices);
                $lessonsArray = $this -> lessonManager -> toArray($lessons);
                $studentsArray = $this -> userManager -> toArray(
                    $this -> userManager -> getApprenticesByLessons($lessons)
                );
                $navtabs = new NavTabs($studentsArray);
                $navtabs -> setTypeChart('radar');
                $renderedNavTabs = $navtabs -> render();


                echo $this -> template -> render(
                    'home',
                    [
                        'homeSetName' => 'E-Car',
                        'nom' => $_SESSION["userData"]["lastName"],
                        'prenom' => $_SESSION["userData"]["firstName"],
                        'listLessonsComponent' => $lessonOptions -> render(),
                        'calendar' => $weeklyCalendar -> render(),
                        'listUsers' => $apprenticeOptions -> render(),
                        'users' => $usersArray,
                        'lessons' => $lessonsArray,
                        'navTabs' => $renderedNavTabs
                    ]
                );
            }
            elseif ($userGrade === UserGrade::APPRENTICE) {
                $lessonOptions = new LessonOptions(['lessons' => $lessons, 'apprentices' => [$this -> userManager
                    -> read($userId)]]);
                $lessonsArray = $this -> lessonManager -> toArray($lessons);

                echo $this -> template -> render(
                    'home',
                    [
                        'homeSetName' => 'E-Car',
                        'nom' => $_SESSION["userData"]["lastName"],
                        'prenom' => $_SESSION["userData"]["firstName"],
                        'listLessonsComponent' => $lessonOptions -> render(),
                        'calendar' => $weeklyCalendar -> render(),
                        'lessons' => $lessonsArray,
                        'users' => $usersArray
                    ]
                );
            }
        }
    }