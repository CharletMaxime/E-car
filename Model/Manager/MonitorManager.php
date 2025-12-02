<?php

    namespace Model\Manager;

    use Injector\Injector;
    use Model\Entities\FeedBack;
    use Model\Entities\Lesson;
    use Model\Entities\Monitor;
    use Model\Interfaces\InterfacesDAO\IMonitorDAO;
    use Model\Interfaces\InterfacesManagers\IMonitorManager;

    /**
     * Manages operations related to the monitor
     */
    class MonitorManager implements IMonitorManager
    {
        private IMonitorDAO $monitorDAO;

        public function __construct()
        {
            $this -> monitorDAO = Injector ::getInstance() -> getMonitorDAO();
        }

        public function evaluateLesson(int $idLesson, Lesson $lesson) {}

        public function gererFeedBack(Lesson $lesson, FeedBack $feedBack) {}

        public function read(int $int): Monitor
        {
            return $this -> monitorDAO -> read($int);
        }
    }
