<?php

    namespace Controller\Router\Route;

    use Controller\NotificationController;
    use Controller\ReservationController;
    use Controller\Router\Route;

    class RouteUpdateReservation extends Route
    {
        private ReservationController $reservationController;
        private NotificationController $nctrl;

        public function __construct(ReservationController $rctrl, NotificationController $nctrl)
        {
            parent ::__construct();
            $this -> reservationController = $rctrl;
            $this -> nctrl = $nctrl;
        }

        public function getRoute(array $params): void
        {
            if ($this -> authorization -> authorize(['MONITOR', 'ADMIN'])) {
                $this -> reservationController -> displayUpdateReservation($params);
            }
            else header('Location: ?action=error&responseCode=404');

        }

        public function postRoute(array $params): void
        {
            if ($this -> authorization -> authorize(['MONITOR', 'ADMIN'])) {
                $this -> reservationController -> updateReservation($params);
                $this -> nctrl -> createNotification($params, $_GET["action"]);
                header('Location: index.php?action=home');
            }
            else header('Location: ?action=error&responseCode=403');
        }
    }