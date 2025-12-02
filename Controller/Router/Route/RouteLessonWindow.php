<?php

namespace Controller\Router\Route;

use Controller\LessonController;
use Controller\NotificationController;
use Controller\Router\Route;
use Exception;

/**
 * Class RouteLessonWindow
 *
 * This class handles the routing for the lesson window.
 *
 * @author MaxenceTeixeira
 */
class RouteLessonWindow extends Route
{
    /**
     * @var LessonController $ctrl The controller responsible for lesson operations.
     */
    private LessonController $ctrl;
    private NotificationController $nctrl;

    /**
     * RouteLessonWindow constructor.
     *
     * @param LessonController $lwctrl The lesson controller instance.
     */
    public function __construct(LessonController $lwctrl, NotificationController $nctrl)
    {
        parent::__construct();
        $this->ctrl = $lwctrl;
        $this->nctrl = $nctrl;
    }

    /**
     * Handle GET requests for the lesson window route.
     *
     * @param array $params The parameters for the route.
     * @return void
     * @throws Exception If the user is not logged in.
     */
    public function getRoute(array $params): void
    {
        if ($this->authorization->authorize(['MONITOR', 'ADMIN'])) {
            $this->ctrl->displayLessonWindow($params);
        }
        else header('Location: ?action=error&responseCode=404');

    }

    /**
     * Handle POST requests for the lesson window route.
     *
     * @param array $params The parameters for the route.
     * @return void
     */
    public function postRoute(array $params): void
    {
        if ($this->authorization->authorize(['MONITOR', 'ADMIN'])) {
            $params['receiver'] = $this->ctrl->read($params['hiddenLessonId'])->getIdApprentice();
            $this->ctrl->updateLesson($params);
            $this->nctrl->createNotification($params, $_GET["action"]);
            header('Location: index.php?action=apprentice-window&lessonId=' . $params['hiddenLessonId']);
        } else header('Location: ?action=error&responseCode=404');

    }
}