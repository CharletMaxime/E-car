<?php

    namespace Controller\Router\Route;

    use Controller\Router\Route;
    use Controller\UserController;
    use Exception;
    use Override;

    /**
     * Route to log in
     */
    class RouteLogin extends Route
    {

        private UserController $userController;

        /**
         * Constructor of RouteLogin
         * @param UserController $userController
         */
        public function __construct(UserController $userController)
        {
            parent ::__construct();
            $this -> userController = $userController;
        }

        /**
         * Display the login page
         * @param array $params
         * @return void
         */
        #[Override] public function getRoute(array $params): void
        {
            session_destroy();
            $this -> userController -> displayLogin();
        }

        /**
         * Request POST the form to login
         * @param array $params
         * @return void
         * @throws Exception
         */
        #[Override] public function postRoute(array $params): void
        {
            try {
                $data =
                    [
                        'username' => $params['username'],
                        'password' => $params['password'],
                    ];
            }
            catch ( Exception $e ) {
                throw new Exception($e -> getMessage());
            }
            $this -> userController -> connexion($data);
        }
    }