<?php

namespace Model\Interfaces\InterfacesManagers;

use Model\Entities\FeedBack;
use Model\Entities\Lesson;
use Model\Entities\Monitor;

interface IMonitorManager
{
    /**
     * @access Public
     * @param int $idLesson
     * @param Lesson $lesson
     */
    public function evaluateLesson(int $idLesson, Lesson $lesson);

    /**
     * @access Public
     * @param Lesson $lesson
     * @param FeedBack $feedBack
     */
    public function gererFeedBack(Lesson $lesson, FeedBack $feedBack);

    /**
     * @access Public
     * @param int $int
     * @return Monitor
     */
    public function read(int $int): Monitor;

}