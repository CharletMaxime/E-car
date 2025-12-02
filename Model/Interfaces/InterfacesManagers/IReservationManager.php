<?php

    namespace Model\Interfaces\InterfacesManagers;

    use Model\Entities\Reservation;

    /**
     * Interface IReservationManager
     *
     * Interface for managing Reservation entities.
     */
    interface IReservationManager
    {
        /**
         * Constructor for IReservationManager.
         */
        public function __construct();

        /**
         * Retrieves all reservations by the monitor's ID.
         *
         * @param int $userId The monitor's ID.
         * @return array An array of Reservation objects.
         */
        public function getAllById(int $userId): array;

        /**
         * Creates a new reservation.
         *
         * @param array $params The parameters for the reservation.
         * @return void
         */
        public function create(array $params): void;

        /**
         * Retrieves a reservation by the apprentice's and monitor's IDs.
         *
         * @param array $params The parameters for the reservation.
         * @return ?Reservation The reservation if found, null otherwise.
         */
        public function read(array $params): ?Reservation;

        /**
         * Updates an existing reservation.
         *
         * @param array $params The parameters for the reservation.
         * @return void
         */
        public function update(array $params): void;

        /**
         * Deletes a reservation by the apprentice's and monitor's IDs.
         *
         * @param array $params The parameters for the reservation.
         * @return void
         */
        public function delete(array $params): void;

        /**
         * Deletes a reservation using a Reservation object.
         *
         * @param Reservation $reservation The reservation to delete.
         * @return void
         */
        public function deleteWithObject(Reservation $reservation): void;

        /**
         * Retrieves all reservations.
         *
         * @return array An array of Reservation objects.
         */
        public function getAll(): array;

        /**
         * Retrieves the last reservation ID.
         *
         * @return int The last reservation ID.
         */
        public function getLastId(): int;

        /**
         * Retrieves a reservation by its ID.
         *
         * @param int $id The ID of the reservation.
         * @return Reservation The reservation object.
         */
        public function getById(int $id): Reservation;

        /**
         * Retrieves the ID of a reservation by its data.
         *
         * @param Reservation $reservation The reservation object.
         * @return int The ID of the reservation.
         */
        public function getIdByData(Reservation $reservation): int;
    }