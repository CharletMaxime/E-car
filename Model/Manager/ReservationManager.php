<?php

    namespace Model\Manager;

    use DateTime;
    use Injector\Injector;
    use Model\Entities\Reservation;
    use Model\Interfaces\InterfacesDAO\IReservationDAO;
    use Model\Interfaces\InterfacesManagers\IReservationManager;


    /**
     * Class ReservationManager
     *
     * Manages operations related to reservations.
     *
     * @package Model\Manager
     */
    class ReservationManager implements IReservationManager
    {
        private IReservationDAO $reservationDAO;

        public function __construct(IReservationDAO $reservation = null)
        {
            if (!$reservation) {
                $this -> reservationDAO = Injector ::getInstance() -> getReservationDAO();
            }
            else {
                $this -> reservationDAO = $reservation;
            }
        }

        public function getAllById(int $userId): array
        {
            return $this -> reservationDAO -> getAllById($userId);
        }

        public function read(array $params): ?Reservation
        {
            return $this -> reservationDAO -> read
            (
                $params['IDApprentice'],
                $params['IDMonitor'],
            );
        }

        public function update(array $params): void
        {
            $reservation = new Reservation
            (
                (int)$params['eleve'],
                (int)$params['hiddenMonitorId'],
                new DateTime($params['datetime']),
                $params['commentaire']
            );

            //teste si eleve est le meme string que oldApprenticeId
            if ((int)$params['eleve'] != (int)$params['oldApprenticeId']) {
                $this -> reservationDAO -> delete(
                    $params['oldApprenticeId'], $params['hiddenMonitorId'], new DateTime($params['datetime']));
                $this -> reservationDAO -> create($reservation);
            }

            else $this -> reservationDAO -> update($reservation);
        }

        public function delete(array $params): void
        {
            $this -> reservationDAO -> delete(
                (int)$params['IDApprentice'],
                (int)$params['IDMonitor'],
                new DateTime($params['date'] . ' ' . $params['time']));
        }

        public function create(array $params): void
        {
            $reservation = new Reservation
            (
                (int)$params['apprentice'],
                (int)$params['hiddenMonitorId'],
                new DateTime($params['datetime']),
                $params['comment']
            );

            $this -> reservationDAO -> create($reservation);
        }

        public function deleteWithObject(Reservation $reservation): void
        {
            $this -> reservationDAO -> delete(
                $reservation -> getIDApprentice(), $reservation -> getIDMonitor(), $reservation -> getStartDate());
        }

        public function getAll(): array
        {
            return $this -> reservationDAO -> getAll();
        }

        public function getLastId(): int
        {
            return $this -> reservationDAO -> getLastId();
        }

        public function getById(int $id): Reservation
        {
            return $this -> reservationDAO -> getById($id);
        }

        public function getIdByData(Reservation $reservation): int
        {
            return $this -> reservationDAO -> getIdByData($reservation);
        }

    }