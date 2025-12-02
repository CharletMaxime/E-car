<?php

    namespace Controller;

    use Components\TimeSlot;
    use Components\UserOptions;
    use Injector\Injector;
    use League\Plates\Engine;
    use Model\Entities\Reservation;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesManagers\IReservationManager;
    use Model\Interfaces\InterfacesManagers\IUserManager;

    /**
     * Class ReservationController
     *
     * This class handles operations related to reservations, such as displaying, updating, and deleting reservations.
     *
     * @package Controller
     */
    class ReservationController
    {
        private IReservationManager $reservationManager;
        private Engine $template;
        private IUserManager $userManager;

        /**
         * ReservationController constructor.
         *
         * Initializes the template engine and managers for reservations, lessons, and users.
         */
        public function __construct()
        {
            $this -> template = new Engine('View');
            $this -> reservationManager = Injector ::getInstance() -> getReservationManager();
            $this -> userManager = Injector ::getInstance() -> getUserManager();

            $translator = Injector ::getInstance() -> getTranslator();
            $this -> template -> registerFunction('translate', function ($key) use ($translator)
            {
                return $translator -> translate($key);
            });
        }

        /**
         * Retrieves all reservations for a specific monitor.
         *
         * @param array $params The parameters for retrieving reservations.
         * @return array|false An array of reservations or false if none found.
         */
        public function getAllByMonitor(array $params): array|false
        {
            $reservations = $this -> reservationManager -> getAllById((int)$_SESSION['userData']['IDUser']);
            return $reservations ? : false;
        }

        /**
         * Updates a reservation with the provided parameters.
         *
         * @param array $params The parameters for updating the reservation.
         * @return void
         */
        public function updateReservation(array $params): void
        {
            $this -> reservationManager -> update($params);
        }

        /**
         * Deletes a reservation with the provided parameters.
         *
         * @param array $params The parameters for deleting the reservation.
         * @return void
         */
        public function deleteReservation(array $params): void
        {
            $this -> reservationManager -> delete($params);
        }

        /**
         * Displays the update reservation view.
         *
         * @param array $params The parameters for displaying the update reservation view.
         * @return void
         */
        public function displayUpdateReservation(array $params): void
        {
            $timeSlot = new TimeSlot([]);
            $apprenticeOptions = new UserOptions($this -> userManager -> getAllByGrade(UserGrade::APPRENTICE));

            echo $this -> template -> render(
                'UpdateReservationWindow',
                [
                    'timeSlotSelect' => $timeSlot -> render(),
                    'listUsers' => $apprenticeOptions -> render()
                ]
            );
        }

        /**
         * Adds a new reservation with the provided parameters.
         *
         * @param array $params The parameters for adding the reservation.
         * @return void
         */
        public function addReservation(array $params): void
        {
            $this -> reservationManager -> create($params);
        }

        /**
         *  Handle the case of a route who needs to get information about a reservation with an id.
         *
         * @param int $id The id of the reservation.
         * @return Reservation The reservation that has the id.
         */
        public function read(int $id): Reservation
        {
            return $this -> reservationManager -> getById($id);
        }

        /**
         * Retrieves the last reservation ID.
         *
         * @return int The last reservation ID.
         */
        public function getLastId(): int
        {
            return $this -> reservationManager -> getLastId();
        }
    }