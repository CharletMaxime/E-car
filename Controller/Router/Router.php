<?php

    namespace Controller\Router;

    use Controller\ErrorController;
    use Controller\HomeController;
    use Controller\LegalController;
    use Controller\LessonController;
    use Controller\NotificationController;
    use Controller\ReservationController;
    use Controller\Router\Route\RouteAddFeedback;
    use Controller\Router\Route\RouteAddLesson;
    use Controller\Router\Route\RouteAddReservation;
    use Controller\Router\Route\RouteCGU;
    use Controller\Router\Route\RouteDeleteLesson;
    use Controller\Router\Route\RouteDeleteReservation;
    use Controller\Router\Route\RouteError;
    use Controller\Router\Route\RouteHandleAccounts;
    use Controller\Router\Route\RouteHome;
    use Controller\Router\Route\RouteLegalMentions;
    use Controller\Router\Route\RouteLessonDashBoard;
    use Controller\Router\Route\RouteLessonWindow;
    use Controller\Router\Route\RouteLogin;
    use Controller\Router\Route\RouteStats;
    use Controller\Router\Route\RouteUpdateReservation;
    use Controller\StatistiquesController;
    use Controller\UserController;
    use Injector\Injector;

    /**
     * Class Router
     *
     * This class handles the routing logic for the application.
     *
     * @package Controller\Router
     * @author Maxime Charlet
     */
    class Router
    {

        /**
         * @var array $routeList List of routes.
         */
        private array $routeList;

        /**
         * @var array $ctrlList List of controllers.
         */
        private array $ctrlList;

        /**
         * @var string $action_key The key for the current action.
         */
        private string $action_key;

        /**
         * Constructor
         *
         * Initializes the router with a default action key.
         *
         * @param string $nameOfAction The name of the action key (default is "action").
         * @return void
         * @author Maxime Charlet
         */
        public function __construct(string $nameOfAction = "action")
        {
            $this -> createControllerList();
            $this -> createRouteList();
        }

        /**
         * Create a Controller in the list
         *
         * Initializes the list of controllers.
         *
         * @return void
         * @author Maxime Charlet
         */
        private function createControllerList(): void
        {
            $this -> ctrlList = [
                "home" => new HomeController(),
                "lesson" => new LessonController(),
                "reservation" => new ReservationController(),
                "notification" => new NotificationController(),
                "stats" => new StatistiquesController(),
                "user" => new UserController(),
                "error" => new ErrorController(),
                "legal" => new LegalController(),
            ];
        }

        /**
         * Create a route in the list
         *
         * Initializes the list of routes.
         *
         * @return void
         * @author Maxime Charlet
         */
        private function createRouteList(): void
        {
            $this -> routeList = [
                "home" => new RouteHome(
                    $this -> ctrlList["home"]),
                "add-lesson" => new RouteAddLesson(
                    $this -> ctrlList["lesson"], $this -> ctrlList["notification"]),
                "lesson-window" => new RouteLessonWindow(
                    $this -> ctrlList["lesson"], $this -> ctrlList["notification"]),
                "apprentice-window" => new RouteLessonDashBoard($this -> ctrlList["lesson"]),
                "delete-lesson" => new RouteDeleteLesson(
                    $this -> ctrlList["lesson"], $this -> ctrlList["notification"]),
                "delete-reservation" => new RouteDeleteReservation(
                    $this -> ctrlList["reservation"], $this -> ctrlList["notification"]),
                "update-reservation" => new RouteUpdateReservation(
                    $this -> ctrlList["reservation"], $this -> ctrlList["notification"]),
                "add-reservation" => new RouteAddReservation(
                    $this -> ctrlList["reservation"], $this -> ctrlList["notification"]),
                "add-feedback" => new RouteAddFeedback(
                    $this -> ctrlList["lesson"], $this -> ctrlList["notification"]),
                "stats" => new RouteStats(
                    $this -> ctrlList["stats"]),
                'handle-accounts' => new RouteHandleAccounts($this -> ctrlList["user"]),
                "login" => new RouteLogin($this -> ctrlList["user"]),
                "error" => new RouteError($this -> ctrlList["error"]),
                "cgu" => new RouteCGU($this -> ctrlList["legal"]),
                "legal-mentions" => new RouteLegalMentions($this -> ctrlList["legal"]),
            ];
        }

        /**
         * Determines the route to call by $_GET or $_POST
         *
         * Routes the request to the appropriate handler based on the HTTP method.
         *
         * @param array $get The $_GET method parameters.
         * @param array $post The $_POST method parameters.
         * @return void
         * @author Maxime Charlet
         */
        public function routing(array $get, array $post): void
        {
            $this -> doEveryRefresh();
            if ($_SERVER["REQUEST_METHOD"] == 'GET') {
                if (isset($get["action"])) {
                    $this -> action_key = $get["action"];
                    $this -> routeList[$this -> action_key] -> getRoute($get);
                }
                else {
                    $this -> routeList["home"] -> getRoute($get);
                }
            }
            else {
                if (isset($get["action"])) {
                    $this -> action_key = $get["action"];
                    $this -> routeList[$this -> action_key] -> postRoute($post);
                }
            }
        }

        /**
         * Check if the user is logged in and check reservations
         */
        private function doEveryRefresh(): void
        {
            if ($_GET["action"] != "login") {
                Injector ::getInstance() -> getLogService() -> isLogged();
                if (isset($_SESSION["userData"])) {
                    Injector ::getInstance() -> getCheckReservationsService() -> checkReservations();
                }
            }
        }

        /**
         * Get the action key
         *
         * Returns the action key.
         *
         * @return string The action key.
         * @access Public
         * @return string
         */
        public function getActionKey(): string
        {
            return $this -> action_key;
        }
    }