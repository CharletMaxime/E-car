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
class RouteAddLesson extends Route
{
    /**
     * @var LessonController $ctrl The controller responsible for lesson operations.
     */
    private LessonController $ctrl;
    private NotificationController $nctrl;

    /**
     * RouteAddLesson constructor.
     *
     * @param LessonController $lessonController The lesson controller instance.
     */
    public function __construct(LessonController $lessonController, NotificationController $nctrl)
    {
        parent::__construct();
        $this->ctrl = $lessonController;
        $this->nctrl = $nctrl;
    }

    /**
     * Handle GET requests for the add lesson route.
     *
     * @param array $params The parameters for the route.
     * @return void
     */
    public function getRoute(array $params): void
    {
        if ($this->authorization->authorize(['MONITOR', 'ADMIN'])) {
            $this->ctrl->displayAddLesson();
        } else {
            header('Location: ?action=error&responseCode=403');
            exit();
        }
    }

    /**
     * Handle POST requests for the add lesson route.
     *
     * @param array $params The parameters for the route.
     * @return void
     */
    public function postRoute(array $params): void
    {
        if ($this->authorization->authorize(['MONITOR', 'ADMIN'])) {
            $this->ctrl->createLesson($params);
            $params['IDLesson'] = $this->ctrl->getLastId();
            $this->nctrl->createNotification($params, $_GET["action"]);
            header('Location: index.php?action=home');
        } else header('Location: ?action=error&responseCode=403', true, 403);
    }
}