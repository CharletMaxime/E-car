<?php

    namespace Controller\Router\Route;

    use Controller\LessonController;
    use Controller\NotificationController;
    use Controller\Router\Route;

    /**
     * Class RouteAddLesson
     *
     * This class handles the routing for adding a lesson.
     *
     * @author MaxenceTeixeira
     */
    class RouteAddFeedback extends Route
    {
        /**
         * @var LessonController $ctrl The controller responsible for lesson operations.
         */
        private LessonController $ctrl;

        /**
         * @var NotificationController $notificationController The controller responsible for notification operations.
         */
        private NotificationController $nctrl;

        /**
         * RouteAddLesson constructor.
         *
         * @param LessonController $lessonController The lesson controller instance.
         */
        public function __construct(LessonController $lessonController, NotificationController $nctrl)
        {
            $this -> ctrl = $lessonController;
            $this -> nctrl = $nctrl;
        }

        /**
         * Handle GET requests for the add lesson route.
         *
         * @param array $params The parameters for the route.
         * @return void
         */
        public function getRoute(array $params): void {}

        /**
         * Handle POST requests for the add lesson route.
         *
         * @param array $params The parameters for the route.
         * @return void
         */
        public function postRoute(array $params): void
        {
                $this->ctrl->addFeedback($params);
                $this->nctrl->createNotification($params, $_GET["action"]);

                if (($params['typePage']) == 'window') {
                    header('Location: index.php?action=lesson-window&lessonId=' . $params['idLesson']);
                }
            else {
                header('Location: index.php?action=apprentice-window&lessonId=' . $params['idLesson']);
            }
        }
    }