<?php

    namespace Service;

    use DateTime;
    use Injector\Injector;
    use Model\Interfaces\InterfacesManagers\ILessonManager;
    use Model\Interfaces\InterfacesManagers\INotificationManager;
    use Model\Interfaces\InterfacesManagers\IReservationManager;
    use Service\Interfaces\ICheckReservations;

    class CheckReservations implements ICheckReservations
    {
        private IReservationManager $reservationManager;
        private INotificationManager $notificationManager;
        private ILessonManager $lessonManager;

        public function __construct()
        {
            $this -> reservationManager = Injector ::getInstance() -> getReservationManager();
            $this -> notificationManager = Injector ::getInstance() -> getNotificationManager();
            $this -> lessonManager = Injector ::getInstance() -> getLessonManager();
        }
        
        public function checkReservations(): void
        {
            $reservations = $this -> reservationManager -> getAllById($_SESSION['userData']['IDUser']);
            $date = new DateTime();

            foreach ($reservations as $reservation) {
                $reservation -> setId($this -> reservationManager -> getIdByData($reservation));
                if ($reservation -> getStartDate() < $date) {
                    $this -> notificationManager -> deleteNotification(
                        $this -> notificationManager -> getIdByReservation($reservation));

                    $this -> reservationManager -> deleteWithObject($reservation);

                    $this -> lessonManager -> createEmptyLesson(
                        $reservation -> getIdApprentice(),
                        $reservation -> getIdMonitor(),
                        $reservation -> getStartDate(),
                        $reservation -> getCommentaire()
                    );

                    $this -> notificationManager -> createNotification(
                        $this -> lessonManager -> read($this -> lessonManager -> getLastId()),
                        'add-lesson');
                }
            }
        }

    }