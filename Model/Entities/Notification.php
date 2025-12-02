<?php

    namespace Model\Entities;

    use DateTime;
    use Model\Enum\NotificationType;
    use Model\Interfaces\InterfacesEntities\CanBeArray;


    /**
     * Class Notification
     *
     * Represent a notification with the associated receiver and type.
     *
     * @package Model\Entities
     * @author Corentin-Legrand
     */
    class Notification implements CanBeArray
    {

        private int $IDNotification;
        private int $IDReceiver;
        private DateTime $DateNotification;
        private bool $Seen;
        private ?int $IDLesson;
        private ?int $IDReservation;
        private NotificationType $typeNotification;


        public function __construct()
        {
            $this -> IDNotification = 0;
            $this -> IDReceiver = 0;
            $this -> DateNotification = new DateTime();
            $this -> Seen = false;
            $this -> IDLesson = null;
            $this -> IDReservation = null;
        }

        public function toArray(): array
        {
            return [
                'IDNotification' => $this -> getIDNotification(),
                'IDReceiver' => $this -> getIDReceiver(),
                'DateNotification' => $this -> getDateNotification() -> format('Y-m-d H:i:s'),
                'Seen' => $this -> isSeen(),
                'IDLesson' => $this -> getIDLesson(),
                'IDReservation' => $this -> getIDReservation(),
                'typeNotification' => $this -> getTypeNotification() -> value
            ];
        }

        /**
         * @return int the id of the notification.
         */
        public function getIDNotification(): int
        {
            return $this -> IDNotification;
        }

        /**
         * @param int $IDNotification the id to set to the notification.
         * @return void
         */
        public function setIDNotification(int $IDNotification): void
        {
            $this -> IDNotification = $IDNotification;
        }

        /**
         * Get the ID of the receiver of the notification.
         *
         * @return int The ID of the receiver.
         */
        public function getIDReceiver(): int
        {
            return $this -> IDReceiver;
        }

        /**
         * Set the ID of the receiver of the notification.
         *
         * @param int $IDReceiver The ID to set for the receiver.
         * @return void
         */
        public function setIDReceiver(int $IDReceiver): void
        {
            $this -> IDReceiver = $IDReceiver;
        }

        /**
         * Get the creation date of the notification.
         *
         * @return DateTime The creation date of the notification.
         */
        public function getDateNotification(): DateTime
        {
            return $this -> DateNotification;
        }

        /**
         * Set the creation date of the notification.
         *
         * @param DateTime $DateNotification The date to set.
         * @return void
         */
        public function setDateNotification(DateTime $DateNotification): void
        {
            $this -> DateNotification = $DateNotification;
        }

        /**
         * Check if the notification has been seen.
         *
         * @return bool True if the notification has been seen, false otherwise.
         */
        public function isSeen(): bool
        {
            return $this -> Seen;
        }

        /**
         * Mark the notification as seen or unseen.
         *
         * @param bool $Seen True to mark as seen, false otherwise.
         * @return void
         */
        public function setSeen(bool $Seen): void
        {
            $this -> Seen = $Seen;
        }

        /**
         * Get the ID of the related lesson, if any.
         *
         * @return int|null The ID of the lesson or null if not applicable.
         */
        public function getIDLesson(): ?int
        {
            return $this -> IDLesson;
        }

        /**
         * Set the ID of the related lesson.
         *
         * @param int|null $IDLesson The ID of the lesson or null.
         * @return void
         */
        public function setIDLesson(?int $IDLesson): void
        {
            $this -> IDLesson = $IDLesson;
        }

        /**
         * Get the ID of the related reservation, if any.
         *
         * @return int|null The ID of the reservation or null if not applicable.
         */
        public function getIDReservation(): ?int
        {
            return $this -> IDReservation;
        }

        /**
         * Set the ID of the related reservation.
         *
         * @param int|null $IDReservation The ID of the reservation or null.
         * @return void
         */
        public function setIDReservation(?int $IDReservation): void
        {
            $this -> IDReservation = $IDReservation;
        }

        /**
         * Get the category of the notification.
         *
         * @return NotificationType The category of the notification.
         */
        public function getTypeNotification(): NotificationType
        {
            return $this -> typeNotification;
        }

        /**
         * Set the type of the notification.
         *
         * @param NotificationType $typeNotification The type to set.
         * @return void
         */
        public function setTypeNotification(NotificationType $typeNotification): void
        {
            $this -> typeNotification = $typeNotification;
        }
    }