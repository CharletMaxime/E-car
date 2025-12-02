<?php

    namespace Model\Interfaces\InterfacesManagers;

    use DateTime;
    use Model\Entities\FeedBack;

    /**
     * Interface IFeedBackManager
     *
     * Provides an interface for managing feedback entities.
     */
    interface IFeedBackManager
    {

        /**
         * Creates a new feedback entry.
         *
         * @param FeedBack $feedBack The feedback entity to create.
         */
        public function create(FeedBack $feedBack): void;

        /**
         * Creates an empty feedback entry.
         *
         * @param int $idMonitor The ID of the monitor.
         * @param DateTime $date The date of the feedback.
         * @return FeedBack The created empty feedback entity.
         */
        public function createEmptyFeedBack(?int $idMonitor, ?DateTime $date, ?string $content): ?FeedBack;

        /**
         * Updates an existing feedback entry.
         *
         * @param FeedBack|null $getFeedBack The feedback entity to update.
         */
        public function update(?FeedBack $getFeedBack): void;

        /**
         * Deletes a feedback entry by ID.
         *
         * @param int $id The ID of the feedback to delete.
         */
        public function delete(int $id): void;

        /**
         * Reads a feedback entry by ID.
         *
         * @param int $id The ID of the feedback to read.
         * @return FeedBack The feedback entity.
         */
        public function read(int $id): FeedBack;

        /**
         * Gets the last inserted feedback ID.
         *
         * @return int The last feedback ID.
         */
        public function getLastId(): int;


        /**
         * @param int $lessonId
         * @return array
         */
        public function getFeedbacksByLesson(int $lessonId): array;

        /**
         * Deletes all feedback entries by lesson ID.
         *
         * @param int $lessonId The ID of the lesson.
         */
        public function deleteAllByLesson(int $lessonId): void;
    }