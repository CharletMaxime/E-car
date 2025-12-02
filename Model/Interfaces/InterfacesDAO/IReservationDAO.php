<?php

    namespace Model\Interfaces\InterfacesDAO;

    use DateTime;
    use Model\Entities\Reservation;
    use PDO;

    /**
     * Interface IReservationDAO
     *
     * This interface defines the methods for managing reservations in the data access layer.
     */
    interface IReservationDAO
    {
        /**
         * Constructor method.
         *
         * @param PDO $db The database connection object.
         */
        public function __construct(PDO $db);

        /**
         * Creates a new reservation.
         *
         * @param object $reservation The reservation object to be created.
         * @return void
         */
        public function create(object $reservation): void;

        /**
         * Reads a reservation based on apprentice and monitor IDs.
         *
         * @param int $idApprentice The ID of the apprentice.
         * @param int $idMonitor The ID of the monitor.
         * @return Reservation|null The reservation object or null if not found.
         */
        public function read(int $idApprentice, int $idMonitor): ?Reservation;

        /**
         * Updates an existing reservation.
         *
         * @param object $reservation The reservation object to be updated.
         * @return void
         */
        public function update(object $reservation): void;

        /**
         * Deletes a reservation based on apprentice ID, monitor ID, and start date.
         *
         * @param int $idApprentice The ID of the apprentice.
         * @param int $idMonitor The ID of the monitor.
         * @param DateTime $startDate The start date of the reservation.
         * @return void
         */
        public function delete(int $idApprentice, int $idMonitor, DateTime $startDate): void;

        /**
         * Retrieves all reservations.
         *
         * @return array An array of all reservation objects.
         */
        public function getAll(): array;

        /**
         * Retrieves all reservations by user ID.
         *
         * @param int $userId The ID of the user.
         * @return array An array of reservation objects for the specified user.
         */
        public function getAllById(int $userId): array;

        public function getLastId(): int;

        public function getById(int $id);

        public function getIdByData(Reservation $reservation);
    }