<?php

    namespace Model\Interfaces\InterfacesManagers;

    use DateMalformedStringException;
    use Model\Entities\Lesson;
    use Model\Entities\Notification;
    use Model\Entities\Reservation;

    /**
     * Interface INotificationManager
     *
     * Defines the methods required for managing notifications.
     */
    interface INotificationManager
    {
        /**
         * Deletes a notification by its ID.
         *
         * @param int $id The ID of the notification to delete.
         * @return void
         */
        public function deleteNotification(int $id): void;

        /**
         * Retrieves notifications for a specific user by their user ID.
         *
         * @param int $userId The ID of the user whose notifications are to be retrieved.
         * @return array An array of notifications.
         * @throws DateMalformedStringException if the date string is not in the correct format.
         */
        public function getNotificationsByUserId(int $userId): array;

        /**
         * Creates a new notification.
         *
         * @param array|Lesson $data The data for the notification.
         * @param string $action The action associated with the notification.
         * @return void
         */
        public function createNotification(array|Lesson $data, string $action): void;

        /**
         * Creates a reservation notification.
         *
         * @param array $data The data for the reservation notification.
         * @return void
         */
        public function ReservationNotification(array $data): void;

        /**
         * Updates a reservation notification.
         *
         * @param array $data The data for updating the reservation notification.
         * @return void
         */
        public function UpdateReservationNotification(array $data): void;

        /**
         * Deletes a reservation notification.
         *
         * @param array $data The data for deleting the reservation notification.
         * @return void
         */
        public function DeleteReservationNotification(array $data): void;

        /**
         * Creates a lesson notification.
         *
         * @param Lesson $data The data for the lesson notification.
         * @return void
         */
        public function LessonNotification(Lesson $data): void;

        /**
         * Updates a lesson notification.
         *
         * @param array $data The data for updating the lesson notification.
         * @return void
         */
        public function UpdateLessonNotification(array $data): void;

        /**
         * Deletes a lesson notification.
         *
         * @param array $data The data for deleting the lesson notification.
         * @return void
         */
        public function DeleteLessonNotification(array $data): void;

        /**
         * Creates a feedback notification.
         *
         * @param array $data The data for the feedback notification.
         * @return void
         */
        public function FeedbackNotification(array $data): void;

        /**
         * Updates a notification from provided data.
         *
         * @param int $id The ID of the notification to update.
         * @param array $data The data for updating the notification.
         * @return void
         * @throws DateMalformedStringException if the date string is not in the correct format.
         */
        public function updateNotificationFromData(int $id, array $data): void;

        /**
         * Retrieves a notification by its ID.
         *
         * @param int $id The ID of the notification to retrieve.
         * @return Notification|null The notification object or null if not found.
         */
        public function getNotificationById(int $id): ?Notification;

        /**
         * Updates a notification.
         *
         * @param Notification $notification The notification object to update.
         * @return void
         */
        public function updateNotification(Notification $notification): void;

        /**
         * Deletes all notifications associated with a specific lesson.
         *
         * @param string $lessonId The ID of the lesson whose notifications are to be deleted.
         * @return void
         */
        public function deleteAllByLesson(string $lessonId): void;

        /**
         * Retrieves the ID of a notification by reservation.
         *
         * @param Reservation $reservation The reservation object.
         * @return int The ID of the notification.
         */
        public function getIdByReservation(Reservation $reservation): int;
    }