<?php

namespace Model\Entities;

/**
 * Class Apprentice
 *
 * Represents an apprentice who can have lessons and a progression.
 *
 * @package Model\Entities
 * @author Corentin Legrand
 */
class Apprentice extends User
{
    /**
     * List of lessons associated with the apprentice.
     *
     * @var Lesson[]
     */
    private array $_lessons = [];

    /**
     * The progression of the apprentice.
     *
     * @var Progression
     */
    private Progression $_progression;

    /**
     * Gets the list of lessons associated with the apprentice.
     *
     * @return Lesson[] The list of lessons.
     */
    public function getLessons(): array
    {
        return $this->_lessons;
    }

    /**
     * Sets the list of lessons associated with the apprentice.
     *
     * @param Lesson[] $lessons The list of lessons to set.
     */
    public function setLessons(array $lessons): void
    {
        $this->_lessons = $lessons;
    }

    /**
     * Gets the progression of the apprentice.
     *
     * @return Progression The progression of the apprentice.
     */
    public function getProgression(): Progression
    {
        return $this->_progression;
    }

    /**
     * Sets the progression of the apprentice.
     *
     * @param Progression $progression The progression to set.
     */
    public function setProgression(Progression $progression): void
    {
        $this->_progression = $progression;
    }
}