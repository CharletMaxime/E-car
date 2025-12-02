<?php

    namespace Controller\Router\Route;

    use Controller\Router\Route;
    use Controller\StatistiquesController;

    class RouteStats extends Route
    {
        private StatistiquesController $stats;

        public function __construct(StatistiquesController $stats)
        {
            parent ::__construct();
            $this -> stats = $stats;
        }

        public function getRoute(array $params): void
        {
            $this -> stats -> displayStats();
        }

        public function postRoute(array $params): void {}
    }