<?php

    namespace Controller\Router\Route;

    use Controller\LessonController;
    use Controller\NotificationController;
    use Controller\Router\Route;

    /**
     * Class RouteDeleteLesson
     * Handles the deletion of lessons via routing.
     *
     * @author De Sousa Mathis
     */
    class RouteDeleteLesson extends Route
    {
        private LessonController $ctrl;
        private NotificationController $nctrl;

        /**
         * RouteDeleteLesson constructor.
         *
         * @param LessonController $lwctrl The controller responsible for lesson operations.
         */
        public function __construct(LessonController $lwctrl, NotificationController $nctrl)
        {
            parent ::__construct();
            $this -> ctrl = $lwctrl;
            $this -> nctrl = $nctrl;
        }

        /**
         * Handles the GET request to delete a lesson.
         *
         * @param array $params The parameters for the request, including the lesson ID.
         */
        public function getRoute(array $params): void
        {
            if ($this -> authorization -> authorize(['MONITOR', 'ADMIN'])) {
                $params["receiver"] = $this -> ctrl -> read((int)$params["lessonId"]) -> getIdApprentice();
                $this -> ctrl -> deleteLesson($params["lessonId"]);
                $this -> nctrl -> createNotification($params, $_GET["action"]);
                header('Location: index.php?action=home&week=' . $_GET['week']);
            }
            else header('Location: ?action=error&responseCode=403');

        }

        /**
         * Handles the POST request. Currently not implemented.
         *
         * @param array $params The parameters for the request.
         */
        public function postRoute(array $params): void {}
    }