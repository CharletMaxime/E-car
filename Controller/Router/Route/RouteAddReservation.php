<?php

    namespace Controller\Router\Route;

    use Controller\NotificationController;
    use Controller\ReservationController;
    use Controller\Router\Route;

    class RouteAddReservation extends Route
    {
        private NotificationController $nctrl;
        private ReservationController $rctrl;

        public function __construct(ReservationController $rctrl, NotificationController $nctrl)
        {
            parent ::__construct();
            $this -> rctrl = $rctrl;
            $this -> nctrl = $nctrl;
        }

        public function getRoute(array $params): void {}


        public function postRoute(array $params): void
        {
            if ($this -> authorization -> authorize(['MONITOR', 'ADMIN'])) {
                $this -> rctrl -> addReservation($params);
                $params['IDReservation'] = $this -> rctrl -> getLastId();
                $this -> nctrl -> createNotification($params, $_GET["action"]);
                header('Location: index.php?action=home&week=' . ($_GET['week'] ?? 0));
            }
            else header('Location: ?action=error&responseCode=403');
        }
    }