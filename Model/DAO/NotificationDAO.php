<?php

    namespace Model\DAO;

    use DateMalformedStringException;
    use DateTime;
    use Model\Entities\Notification;
    use Model\Entities\Reservation;
    use Model\Enum\NotificationType;
    use Model\Interfaces\InterfacesDAO\IDAO;
    use Model\Interfaces\InterfacesDAO\INotificationDAO;
    use PDO;

    /**
     * Class NotificationDAO
     *
     * Data Access Object for Notification entities.
     *
     * @package Model\DAO
     */
    class NotificationDAO implements INotificationDAO, IDAO
    {
        /**
         * @var PDO the object use to communicate with the database.
         */
        private PDO $db;

        /**
         * NotificationDAO constructor.
         *
         * @param PDO $db The PDO database connection.
         */
        public function __construct(PDO $db)
        {
            $this -> db = $db;
        }

        /**
         * Create a new notification in the database.
         *
         * @param object $notification The notification to be created.
         * @return void
         */
        public function create(object $notification): void
        {
            /** @var Notification $notification */
            $stmt = $this -> db -> prepare(
                'INSERT INTO notifications (Date_creation, Seen, Type_notification, IDUser, IDLesson, IDReservation) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt -> execute([
                                 $notification -> getDateNotification() -> format('Y-m-d H:i:s'),
                                 $notification -> isSeen() ? 1 : 0,
                                 $notification -> getTypeNotification() -> value,
                                 $notification -> getIDReceiver(),
                                 $notification -> getIDLesson(),
                                 $notification -> getIDReservation()
                             ]);

            $notification -> setIDNotification($this -> getLastId());
        }

        /**
         * Get the last inserted ID.
         *
         * @return int The last inserted ID.
         */
        public function getLastId(): int
        {
            $stmt = $this -> db -> query('SELECT IDNotif FROM notifications ORDER BY IDNotif DESC LIMIT 1');
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return $row['IDNotif'];
        }

        /**
         * Read a notification from the database.
         *
         * @param int $id The ID of the notification to read.
         * @return Notification|null The notification object or null if not found.
         * @throws DateMalformedStringException
         */
        public function read(int $id): ?Notification
        {
            $stmt = $this -> db -> prepare('SELECT * FROM notifications WHERE IDNotif = ?');
            $stmt -> execute([$id]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            if ($row) return $this -> getNotification($row);
            return null;
        }

        /**
         * @param mixed $row The row from the database.
         * @return Notification The notification object.
         * @throws DateMalformedStringException If the date is not in the correct format.
         */
        public function getNotification(mixed $row): Notification
        {
            $notification = new Notification();
            $notification -> setIDNotification($row['IDNotif']);
            $notification -> setDateNotification(new DateTime($row['Date_creation']));
            $notification -> setSeen($row['Seen']);
            $notification -> setTypeNotification(NotificationType ::from($row['Type_notification']));
            $notification -> setIDReceiver($row['IDUser']);
            $notification -> setIDLesson((int)$row['IDLesson'] ?? null);

            return $notification;
        }

        /**
         * Update an existing notification in the database.
         *
         * @param Notification $notification The notification to update.
         * @return void
         */
        public function update(object $notification): void
        {
            /** @var Notification $notification */
            $stmt = $this -> db -> prepare(
                'UPDATE notifications SET Date_creation = ?, Seen = ?, Type_notification = ?, IDUser = ?, IDLesson = ? WHERE IDNotif = ?'
            );
            $stmt -> execute([
                                 $notification -> getDateNotification() -> format('Y-m-d H:i:s'),
                                 $notification -> isSeen(),
                                 $notification -> getTypeNotification(),
                                 $notification -> getIDReceiver(),
                                 $notification -> getIDLesson(),
                                 $notification -> getIDNotification(),
                             ]);
        }

        /**
         * Delete a notification from the database.
         *
         * @param int $id The ID of the notification to delete.
         * @return void
         */
        public function delete(int $id): void
        {
            $stmt = $this -> db -> prepare('DELETE FROM notifications WHERE IDNotif = ?');
            $stmt -> execute([$id]);
        }

        /**
         * @throws DateMalformedStringException
         */
        public function getNotificationsByUserId(int $userId): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM notifications WHERE IDUser = ? ORDER BY Date_creation DESC');
            $stmt -> execute([$userId]);
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

            $notifications = [];
            foreach ($rows as $row) {
                $notification = $this -> getNotification($row);
                $notifications[] = $notification;
            }

            return $notifications;
        }

        /**
         * @throws DateMalformedStringException If the date is not in the correct format.
         */
        public function getAll(): array
        {
            $stmt = $this -> db -> query('SELECT * FROM notifications');
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

            $notifications = [];
            foreach ($rows as $row) {
                $notification = $this -> getNotification($row);
                $notifications[] = $notification;
            }

            return $notifications;
        }

        public function deleteAllByLesson(int $lessonId): void
        {
            $stmt = $this -> db -> prepare('DELETE FROM notifications WHERE IDLesson = ?');
            $stmt -> execute([$lessonId]);
        }

        public function getIdByReservation(Reservation $reservation): int
        {
            $stmt = $this -> db -> prepare('SELECT IDNotif FROM notifications WHERE IDReservation = ? AND IDUser = ?');
            $stmt -> execute([$reservation -> getId(), $reservation -> getIDApprentice()]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            return (int)$row['IDNotif'];
        }

    }