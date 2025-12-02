<?php

    namespace Model\Interfaces\InterfacesDAO;

    /**
     * Interface IFeedBackDAO
     *
     * Interface for the FeedBackDAO class.
     *
     * @package Model\Interfaces\InterfacesDAO
     */
    interface IFeedBackDAO
    {

        /**
         * Retrieves the last ID of a feedback from the database.
         *
         * @return int The last ID of a feedback.
         */
        public function getLastId(): int;


        /**
         * Get all the feedbacks related to a lesson
         *
         * @param int $lessonId the id of a lesson
         * @return array the array of all the feedbacks related to the lesson given
         */
        public function getFeedBacksByLesson(int $lessonId): array;


        /**
         * Deletes all the feedbacks related to a given lesson
         *
         * @param int $lessonId the id of the lesson
         * @return void
         */
        public function deleteAllByLesson(int $lessonId): void;

    }