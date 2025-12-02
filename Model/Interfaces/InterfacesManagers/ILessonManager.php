<?php

    namespace Model\Interfaces\InterfacesManagers;

    use DateTime;
    use Model\Entities\Lesson;
    use Model\entities\Statable;
    use Model\enum\Qualification;
    use Model\enum\Skills;

    /**
     * Interface ILessonManager
     *
     * Provides an interface for managing lesson entities.
     */
    interface ILessonManager
    {


        /**
         * Updates an existing lesson.
         *
         * @param Statable $lesson The lesson entity to update.
         */
        public function update(Statable $lesson): void;

        /**
         * Deletes a lesson by ID.
         *
         * @param int $id The ID of the lesson to delete.
         */
        public function delete(int $id): void;

        /**
         * Reads a lesson by ID.
         *
         * @param int $id The ID of the lesson to read.
         * @return Lesson The lesson entity.
         */
        public function read(int $id): Lesson;

        /**
         * Creates a new lesson.
         *
         * @param array $data The data for the new lesson.
         */
        public function createLesson(array $data): void;

        /**
         * Creates an empty lesson.
         *
         * @param int $apprenticeId The ID of the apprentice.
         * @param int $monitorId The ID of the monitor.
         * @param DateTime $dateLesson The date of the lesson.
         * @param string $feedback The feedback for the lesson.
         */
        public function createEmptyLesson(int    $apprenticeId, int $monitorId, DateTime $dateLesson,
                                          string $feedback): void;

        /**
         * Updates a lesson with the provided data.
         *
         * @param array $data The data to update the lesson with.
         */
        public function updateLesson(array $data): void;

        /**
         * Gets lessons by monitor ID.
         *
         * @param int $id The ID of the monitor.
         * @return Lesson[] An array of lessons.
         */
        public function getLessonsById(int $id): array;

        /**
         * Gets a qualification by an integer parameter.
         *
         * @param int $param The parameter to get the qualification with.
         * @return Qualification The qualification entity.
         */
        public function getQualificationWithInt(int $param): Qualification;

        /**
         * Gets a skill name by skill ID.
         *
         * @param int $skillId The ID of the skill.
         * @return Skills The skill entity.
         */
        public function getNameSkillWithID(int $skillId): Skills;

        /**
         * Gets the last ID.
         *
         * @return int The last ID.
         */
        public function getLastId(): int;

        /**
         * Converts an array of lessons to an array.
         *
         * @param Lesson[] $lessons The array of lessons.
         * @return array The array of lessons as an array.
         */
        public function toArray(array $lessons): array;
    }