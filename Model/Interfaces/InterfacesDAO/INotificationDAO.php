<?php

    namespace Model\Interfaces\InterfacesDAO;

    use DateMalformedStringException;
    use Model\Entities\Notification;
    use Model\Entities\Reservation;

    interface INotificationDAO
    {
        /**
         * Retrieves the last inserted ID.
         *
         * @return int The last inserted ID.
         */
        public function getLastId(): int;

        /**
         * Converts a database row to a Notification object.
         *
         * @param mixed $row The database row.
         * @return Notification The notification object.
         * @throws DateMalformedStringException If the date is not in the correct format.
         */
        public function getNotification(mixed $row): Notification;

        /**
         * Retrieves notifications by user ID.
         *
         * @param int $userId The user ID.
         * @return array An array of notifications.
         */
        public function getNotificationsByUserId(int $userId): array;

        /**
         * Deletes all notifications associated with a lesson.
         *
         * @param int $lessonId The lesson ID.
         * @return void
         */
        public function deleteAllByLesson(int $lessonId): void;

        /**
         * Retrieves the ID of a notification by reservation.
         *
         * @param Reservation $reservation The reservation object.
         * @return int The notification ID.
         */
        public function getIdByReservation(Reservation $reservation): int;
    }