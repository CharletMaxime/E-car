<?php

    namespace Controller\Router\Route;

    use Controller\HomeController;
    use Controller\Router\Route;
    use DateMalformedStringException;

    /**
     * Class RouteHome
     *
     * This class handles the routing for the home page.
     *
     * @author MaxenceTeixeira
     */
    class RouteHome extends Route
    {
        /**
         * @var HomeController $homeController The controller responsible for home page operations.
         */
        private HomeController $homeController;

        /**
         * RouteHome constructor.
         *
         * @param HomeController $homeController The home controller instance.
         */
        public function __construct(HomeController $homeController)
        {
            parent ::__construct();
            $this -> homeController = $homeController;
        }

        /**
         * Handle GET requests for the home route.
         *
         * @param array $params The parameters for the route.
         * @return void
         * @throws DateMalformedStringException If the date string is malformed.
         */
        public function getRoute(array $params): void
        {
            $this -> homeController -> index($params);
        }

        /**
         * Handle POST requests for the home route.
         *
         * @param array $params The parameters for the route.
         * @return void
         */
        public function postRoute(array $params): void {}
    }