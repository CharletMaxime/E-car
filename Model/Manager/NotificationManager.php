<?php

    namespace Model\Manager;

    use DateMalformedStringException;
    use DateTime;
    use Injector\Injector;
    use Model\Entities\Lesson;
    use Model\Entities\Notification;
    use Model\Entities\Reservation;
    use Model\Enum\NotificationType;
    use Model\Interfaces\InterfacesDAO\INotificationDAO;
    use Model\Interfaces\InterfacesManagers\INotificationManager;

    class NotificationManager implements INotificationManager
    {
        public INotificationDAO $notificationDAO;

        public function __construct()
        {
            $this -> notificationDAO = Injector ::getInstance() -> getNotificationDAO();
        }

        public function deleteNotification(int $id): void
        {
            $this -> notificationDAO -> delete($id);
        }

        /**
         */
        public function getNotificationsByUserId(int $userId): array
        {
            return $this -> notificationDAO -> getNotificationsByUserId($userId);
        }

        public function createNotification(array|Lesson $data, string $action): void
        {
            switch ($action) {
                case 'add-reservation':
                    $this -> ReservationNotification($data);
                    break;
                case 'update-reservation':
                    $this -> UpdateReservationNotification($data);
                    break;
                case 'delete-reservation':
                    $this -> DeleteReservationNotification($data);
                    break;
                case 'add-lesson':
                    $this -> LessonNotification($data);
                    break;
                case 'lesson-window':
                    $this -> UpdateLessonNotification($data);
                    break;
                case 'delete-lesson':
                    $this -> DeleteLessonNotification($data);
                    break;
                case 'add-feedback':
                    $this -> FeedbackNotification($data);
                    break;
                default:
                    break;

            }
        }

        public function ReservationNotification(array $data): void
        {
            $newNotif = new Notification();
            $newNotif -> setDateNotification(new DateTime());
            $newNotif -> setSeen(false);
            $newNotif -> setTypeNotification(NotificationType::NOTIF_RESERVATION_ADDED);
            $newNotif -> setIDReceiver($data['apprentice']);
            $newNotif -> setIDReservation($data['IDReservation']);

            $this -> notificationDAO -> create($newNotif);
        }

        public function UpdateReservationNotification(array $data): void
        {
            $newNotif = new Notification();
            $newNotif -> setDateNotification(new DateTime());
            $newNotif -> setSeen(false);
            $newNotif -> setTypeNotification(NotificationType::NOTIF_RESERVATION_UPDATED);
            $newNotif -> setIDReceiver($data['eleve']);
            $newNotif -> setIDReservation($data['IDReservation']);

            $this -> notificationDAO -> create($newNotif);
        }

        public function DeleteReservationNotification(array $data): void
        {
            $newNotif = new Notification();
            $newNotif -> setDateNotification(new DateTime());
            $newNotif -> setSeen(false);
            $newNotif -> setTypeNotification(NotificationType::NOTIF_RESERVATION_DELETED);
            $newNotif -> setIDReceiver($data['IDApprentice']);

            $this -> notificationDAO -> create($newNotif);
        }

        public function LessonNotification(Lesson $data): void
        {
            $notifApprentice = new Notification();
            $notifApprentice -> setDateNotification(new DateTime());
            $notifApprentice -> setSeen(false);
            $notifApprentice -> setTypeNotification(NotificationType::NOTIF_LESSON_ADDED);
            $notifApprentice -> setIDReceiver($data -> getIdApprentice());
            $notifApprentice -> setIDLesson($data -> getId());

            $this -> notificationDAO -> create($notifApprentice);

            $notifMonitor = new Notification();
            $notifMonitor -> setDateNotification(new DateTime());
            $notifMonitor -> setSeen(false);
            $notifMonitor -> setTypeNotification(NotificationType::NOTIF_EVALUATION_NEEDED);
            $notifMonitor -> setIDReceiver($data -> getIdMonitor());
            $notifMonitor -> setIDLesson($data -> getId());

            $this -> notificationDAO -> create($notifMonitor);
        }

        public function UpdateLessonNotification(array $data): void
        {
            $newNotif = new Notification();
            $newNotif -> setDateNotification(new DateTime());
            $newNotif -> setSeen(false);
            $newNotif -> setTypeNotification(NotificationType::NOTIF_LESSON_UPDATED);
            $newNotif -> setIDReceiver($data['receiver']);
            $newNotif -> setIDLesson($data['hiddenLessonId']);

            $this -> notificationDAO -> create($newNotif);
        }

        public function DeleteLessonNotification(array $data): void
        {
            $newNotif = new Notification();
            $newNotif -> setDateNotification(new DateTime());
            $newNotif -> setSeen(false);
            $newNotif -> setTypeNotification(NotificationType::NOTIF_LESSON_DELETED);
            $newNotif -> setIDReceiver($data['receiver']);

            $this -> notificationDAO -> create($newNotif);

        }

        public function FeedbackNotification(array $data): void
        {
            $newNotif = new Notification();
            $newNotif -> setDateNotification(new DateTime());
            $newNotif -> setSeen(false);
            $newNotif -> setTypeNotification(NotificationType::NOTIF_FEEDBACK_ADDED);
            $newNotif -> setIDReceiver($data['receiver']);
            $newNotif -> setIDLesson($data['idLesson']);

            $this -> notificationDAO -> create($newNotif);
        }

        /**
         * @throws DateMalformedStringException if the date string is not in the correct format.
         */
        public function updateNotificationFromData(int $id, array $data): void
        {
            $notification = $this -> getNotificationById($id);
            if ($notification) {
                $notification -> setDateNotification(new DateTime($data['date']));
                $notification -> setSeen($data['seen']);
                $notification -> setTypeNotification($data['type']);
                $notification -> setIDReceiver($data['userId']);
                $notification -> setIDLesson((int)$data['lessonId'] ?? null);

                $this -> updateNotification($notification);
            }
        }

        public function getNotificationById(int $id): ?Notification
        {
            return $this -> notificationDAO -> read($id);
        }

        public function updateNotification(Notification $notification): void
        {
            $this -> notificationDAO -> update($notification);
        }

        public function deleteAllByLesson(string $lessonId): void
        {
            $this -> notificationDAO -> deleteAllByLesson((int)$lessonId);
        }

        public function getIdByReservation(Reservation $reservation): int
        {
            return $this -> notificationDAO -> getIdByReservation($reservation);
        }

    }