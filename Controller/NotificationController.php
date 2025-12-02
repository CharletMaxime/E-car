<?php

    namespace Controller;

    use DateMalformedStringException;
    use Injector\Injector;
    use Model\Interfaces\InterfacesManagers\ILessonManager;
    use Model\Interfaces\InterfacesManagers\INotificationManager;
    use Model\Interfaces\InterfacesManagers\IReservationManager;

    /**
     * Controller for Notifications
     *
     * This class handles the logic for the notification View, including creating, updating, and deleting notifications.
     *
     * @package Controller
     */
    class NotificationController
    {
        private INotificationManager $notificationManager;
        private ILessonManager $lessonManager;
        private IReservationManager $reservationManager;

        /**
         * NotificationController constructor.
         *
         * Initializes the managers for notifications, lessons, and reservations.
         */
        public function __construct()
        {
            $this -> notificationManager = Injector ::getInstance() -> getNotificationManager();
            $this -> lessonManager = Injector ::getInstance() -> getLessonManager();
            $this -> reservationManager = Injector ::getInstance() -> getReservationManager();

        }


        /**
         * Create a notification.
         *
         * @param array $data The data to create the notification with.
         * @param string $action The action to create the notification for.
         */
        public function createNotification(array $data, string $action): void
        {
            if ($action === 'add-feedback') {
                $data['receiver'] = $this -> lessonManager -> read($data['idLesson']) -> getIdApprentice();
            }
            if ($action === 'update-reservation') {
                $dataForReservation = [
                    'IDApprentice' => $data['eleve'],
                    'IDMonitor' => $data['hiddenMonitorId'],
                ];
                $data['IDReservation'] = $this -> reservationManager -> read($dataForReservation) -> getId();
            }

            $this -> notificationManager -> createNotification($data, $action);
        }

        /**
         * Update a notification.
         *
         * @param int $id The ID of the notification to update.
         * @param array $data The data to update the notification with.
         *
         * @throws DateMalformedStringException If the date string is malformed.
         */
        public function updateNotification(int $id, array $data): void
        {
            $this -> notificationManager -> updateNotificationFromData($id, $data);
        }

        /**
         * Delete a notification.
         *
         * @param int $id The ID of the notification to delete.
         */
        public function deleteNotification(int $id): void
        {
            $this -> notificationManager -> deleteNotification($id);
        }
    }