<?php

    namespace Controller\Router\Route;

    use Controller\LessonController;
    use Controller\Router\Route;

    /**
     * Class RouteLessonDashBoard
     *
     * This class handles the routing for the lesson dashboard.
     *
     * @author MaxenceTeixeira
     */
    class RouteLessonDashBoard extends Route
    {
        /**
         * @var LessonController $ctrl The controller responsible for lesson operations.
         */
        private LessonController $ctrl;

        /**
         * RouteLessonDashBoard constructor.
         *
         * @param LessonController $lwctrl The lesson controller instance.
         */
        public function __construct(LessonController $lwctrl)
        {
            parent ::__construct();
            $this -> ctrl = $lwctrl;
        }

        /**
         * Handle GET requests for the lesson dashboard route.
         *
         * @param array $params The parameters for the route.
         * @return void
         */
        public function getRoute(array $params): void
        {
            $this -> ctrl -> displayLessonDashboard((int)$params["lessonId"]);
        }

        /**
         * Handle POST requests for the lesson dashboard route.
         *
         * @param array $params The parameters for the route.
         * @return void
         */
        public function postRoute(array $params): void
        {
            // TODO: Implement postRoute() method.
        }
    }