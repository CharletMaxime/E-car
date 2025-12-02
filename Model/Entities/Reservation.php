<?php

    namespace Model\Entities;

    use DateTime;
    use Model\Interfaces\InterfacesEntities\CanBeArray;

    /**
     * Class Reservation
     * Represents a reservation entity with two user IDs, a start date, and an optional comment.
     */
    class Reservation implements CanBeArray
    {
        private int $IDApprentice;
        private int $IDMonitor;
        private DateTime $startDate;
        private ?string $commentaire;
        private ?int $id;

        /**
         * Reservation constructor.
         *
         * @param int $IDApprentice The first user ID.
         * @param int $IDMonitor The second user ID.
         * @param DateTime|null $startDate The start date of the reservation.
         * @param string|null $commentaire An optional comment for the reservation.
         */
        public function __construct(int     $IDApprentice, int $IDMonitor, ?DateTime $startDate = null,
                                    ?string $commentaire = null, int $id = null)
        {
            $this -> IDApprentice = $IDApprentice;
            $this -> IDMonitor = $IDMonitor;
            $this -> startDate = $startDate;
            $this -> commentaire = $commentaire;
            $this -> id = $id;
        }

        public function toArray(): array
        {
            return [
                'id' => $this -> getId(),
                'IDApprentice' => $this -> getIDApprentice(),
                'IDMonitor' => $this -> getIDMonitor(),
                'startDate' => $this -> getStartDate() -> format('Y-m-d H:i:s'),
                'commentaire' => $this -> getCommentaire()
            ];
        }

        public function getId(): ?int
        {
            return $this -> id;
        }

        public function setId(int $id)
        {
            $this -> id = $id;
        }

        /**
         * Get the first user ID.
         *
         * @return int The first user ID.
         */
        public function getIDApprentice(): int
        {
            return $this -> IDApprentice;
        }

        /**
         * Set the first user ID.
         *
         * @param int $IDApprentice The first user ID.
         */
        public function setIDApprentice(int $IDApprentice): void
        {
            $this -> IDApprentice = $IDApprentice;
        }

        /**
         * Get the second user ID.
         *
         * @return int The second user ID.
         */
        public function getIDMonitor(): int
        {
            return $this -> IDMonitor;
        }

        /**
         * Set the second user ID.
         *
         * @param int $IDMonitor The second user ID.
         */
        public function setIDMonitor(int $IDMonitor): void
        {
            $this -> IDMonitor = $IDMonitor;
        }

        /**
         * Get the start date of the reservation.
         *
         * @return DateTime The start date of the reservation.
         */
        public function getStartDate(): DateTime
        {
            return $this -> startDate;
        }

        /**
         * Set the start date of the reservation.
         *
         * @param DateTime $startDate The start date of the reservation.
         */
        public function setStartDate(DateTime $startDate): void
        {
            $this -> startDate = $startDate;
        }

        /**
         * Get the comment for the reservation.
         *
         * @return string|null The comment for the reservation.
         */
        public function getCommentaire(): ?string
        {
            return $this -> commentaire;
        }

        /**
         * Set the comment for the reservation.
         *
         * @param string|null $commentaire The comment for the reservation.
         */
        public function setCommentaire(?string $commentaire): void
        {
            $this -> commentaire = $commentaire;
        }
    }