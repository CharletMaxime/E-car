<?php

    namespace Model\DAO;

    use DateTime;
    use Model\Entities\Reservation;
    use Model\Interfaces\InterfacesDAO\IReservationDAO;
    use PDO;

    /**
     * Class ReservationDAO
     *
     * Data Access Object for Reservation entities.
     *
     * @package Model\DAO
     */
    class ReservationDAO implements IReservationDAO
    {
        private PDO $db;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
        }

        public function create(object $reservation): void
        {
            $stmt = $this -> db -> prepare(
                'INSERT INTO reservations (IDApprentice, IDMonitor, start_date, commentaire) VALUES (?, ?, ?, ?)');
            $stmt -> execute([
                                 $reservation -> getIDApprentice(),
                                 $reservation -> getIDMonitor(),
                                 $reservation -> getStartDate() -> format('Y-m-d H:i:s'),
                                 $reservation -> getCommentaire()
                             ]);
        }

        public function read(int $idApprentice, int $idMonitor): ?Reservation
        {
            $stmt = $this -> db -> prepare('SELECT * FROM reservations WHERE IDApprentice = ? AND IDMonitor = ?');
            $stmt -> execute([$idApprentice, $idMonitor]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            if ($row) {
                return new Reservation(
                    $row['IDApprentice'],
                    $row['IDMonitor'],
                    new DateTime($row['start_date']),
                    $row['commentaire'],
                    (int)$row['id']);
            }

            return null;
        }

        public function update(object $reservation): void
        {
            $stmt = $this -> db -> prepare(
                'UPDATE reservations SET commentaire = ? WHERE IDApprentice = ? AND IDMonitor = ?');

            $stmt -> execute([
                                 $reservation -> getCommentaire(),
                                 $reservation -> getIDApprentice(),
                                 $reservation -> getIDMonitor()
                             ]);
        }

        public function delete(int $idApprentice, int $idMonitor, DateTime $startDate): void
        {
            $stmt = $this -> db -> prepare(
                'DELETE FROM reservations WHERE IDApprentice = ? AND IDMonitor = ? AND start_date = ?');
            $stmt -> execute([$idApprentice, $idMonitor, $startDate -> format('Y-m-d H:i:s')]);
        }

        public function getAll(): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM reservations');
            $stmt -> execute();
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $reservations = [];

            if ($rows) {
                foreach ($rows as $row)
                    $reservations[] = new Reservation(
                        $row['IDApprentice'],
                        $row['IDMonitor'],
                        new DateTime($row['start_date']),
                        $row['commentaire']);
            }

            return $reservations;
        }

        public function getAllById(int $userId): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM reservations WHERE IDApprentice = ? OR IDMonitor = ?');
            $stmt -> execute([$userId, $userId]);
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $reservations = [];

            foreach ($rows as $row) {
                $reservation = new Reservation(
                    $row['IDApprentice'], $row['IDMonitor'], new DateTime($row['start_date']), $row['commentaire']);
                $reservations[] = $reservation;
            }

            return $reservations;
        }

        public function getLastId(): int
        {
            $stmt = $this -> db -> prepare('SELECT MAX(id) FROM reservations');
            $stmt -> execute();
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return (int)$row['MAX(id)'];
        }

        public function getById(int $id): ?Reservation
        {
            $stmt = $this -> db -> prepare('SELECT * FROM reservations WHERE id = ?');
            $stmt -> execute([$id]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            if ($row) {
                return new Reservation(
                    $row['IDApprentice'], $row['IDMonitor'], new DateTime($row['start_date']), $row['commentaire']);
            }

            return null;
        }

        public function getIdByData(Reservation $reservation)
        {
            $stmt = $this -> db -> prepare(
                'SELECT id FROM reservations WHERE IDApprentice = ? AND IDMonitor = ? AND start_date = ?');
            $stmt -> execute(
                [$reservation -> getIDApprentice(), $reservation -> getIDMonitor(), $reservation -> getStartDate()
                                                                                                 -> format(
                                                                                                     'Y-m-d H:i:s')]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return (int)$row['id'];
        }
    }