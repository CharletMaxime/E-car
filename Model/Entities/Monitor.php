<?php

namespace Model\Entities;

/**
 * Class Monitor
 *
 * Represents a monitor who can evaluate, comment, and manage lessons.
 *
 * @package Model\Entities
 */
class Monitor extends User
{
    /**
     * List of lessons associated with the monitor.
     *
     * @var Lesson[]
     */
    private array $_lessons = [];

    /**
     * Gets the list of lessons associated with the monitor.
     *
     * @return Lesson[] The list of lessons.
     */
    public function getLessons(): array
    {
        return $this->_lessons;
    }

    /**
     * Sets the list of lessons associated with the monitor.
     *
     * @param Lesson[] $lessons The list of lessons to set.
     */
    public function setLessons(array $lessons): void
    {
        $this->_lessons = $lessons;
    }
}
