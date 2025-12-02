<?php

    namespace Controller;

    use Components\UserOptions;
    use Injector\Injector;
    use League\Plates\Engine;
    use Model\Interfaces\InterfacesManagers\ILoginManager;
    use Model\Interfaces\InterfacesManagers\IUserManager;

    /**
     * Class UserController
     *
     * This class handles user-related operations such as login, logout, and adding lessons.
     *
     * @access Public
     * @package Controller
     * @author Corentin Legrand
     */
    class UserController
    {
        private IUserManager $userManager;
        private ILoginManager $loginManager;
        private Engine $template;

        /**
         * UserController constructor.
         *
         * Initializes the template engine and managers for users and logins.
         */
        public function __construct()
        {
            $this -> template = new Engine('View');
            $this -> userManager = Injector ::getInstance() -> getUserManager();
            $this -> loginManager = Injector ::getInstance() -> getLoginManager();


            $translator = Injector ::getInstance() -> getTranslator();
            $this -> template -> registerFunction('translate', function ($key) use ($translator)
            {
                return $translator -> translate($key);
            });

        }

        /**
         * User login
         * This method is responsible for logging in a user with the provided username and password.
         * Make the session_start() with the differents informations needed.
         *
         * @note username and the password are required
         * @param array $data current data needed to connect the user
         * @return void
         * @author Maxime Charlet
         */
        public function connexion(array $data = []): void
        {
            $value = $this -> loginManager -> authenticate($data['password'], $data['username']);
            //Check if the user correspond to the datas in the database

            if ($value) {
                $value = $value -> toArray();
                if ($this -> userManager -> read($value['IDUser']) -> getGrade() -> value != 'ADMIN') {
                    $this -> fillUserData($value);
                    http_response_code(303);
                    header('Location: index.php?action=home');
                }
                else {
                    $this -> fillAdminData($value);
                    header('Location: index.php?action=handle-accounts');
                }
                exit();
            }
            //Case of error(s) in field(s)
            else {
                session_destroy();
                //Display the connexion view with the errors in fields and an error message in a variable $error
                echo $this -> template -> render('login', [
                    'error' => 'Nom d\'utilisateur ou mot de passe incorrect.',
                    'data' => $data // Keep the fields sets to see where is the error
                ]);
            }
        }

        /**
         * Fill the user data in the session
         *
         * @param array $params
         * @return void
         */
        private function fillUserData(array $params): void
        {
            $_SESSION['isConnected'] = true;
            $_SESSION['userData']['IDUser'] = (int)$params['IDUser'];
            $_SESSION['userData']['username'] = $params['username'];
            $_SESSION['userData']['grade'] = $this -> userManager -> read((int)$params['IDUser'])
                                                                  -> getGrade() -> value;
            $_SESSION['userData']['firstName'] = $this -> userManager -> read((int)$params['IDUser']) -> getFirstName();
            $_SESSION['userData']['lastName'] = $this -> userManager -> read((int)$params['IDUser']) -> getLastName();
        }

        /**
         * Fill the admin data in the session
         *
         * @param array $value
         * @return void
         */
        private function fillAdminData(array $value): void
        {
            $_SESSION['isConnected'] = true;
            $_SESSION['adminData'] = $value;
            $_SESSION['adminData']['grade'] = $this -> userManager -> read((int)$value['IDUser'])
                                                                   -> getGrade() -> value;
            $_SESSION['adminData']['firstName'] = $this -> userManager -> read((int)$value['IDUser']) -> getFirstName();
            $_SESSION['adminData']['lastName'] = $this -> userManager -> read((int)$value['IDUser']) -> getLastName();
        }

        /**
         * Admin login
         * This method is responsible for logging in an admin with the provided username and password.
         * Make the session_start() with the different information needed.
         *
         * @note username and the password are required
         * @param array $params current data needed to connect the user
         * @return void
         */
        public function adminConnexion(array $params): void
        {
            $this -> fillUserData($params);
            http_response_code(303);
            header('Location: index.php?action=home');
        }

        /**
         * Return the login page
         * @return void
         */
        public function displayLogin(): void
        {
            echo $this -> template -> render('login', [
                'translator' => Injector ::getInstance() -> getTranslator(),
                'error' => ''

            ]);
        }

        /**
         * Log out the user
         * Will destroy the session set
         *
         * @access public
         * @param array $data
         * @return void
         */
        public function deconnexion(array $data = []): void
        {
            if ($this -> loginManager -> authenticate($data['password'], $data['username'])) {
                $_SESSION['isConnected'] = false;
                http_response_code(303);
                header('Location: /');
                exit();
            }
        }

        /**
         *  Display the handle accounts view.
         *
         * @return void
         */
        public function displayHandleAccountsView(): void
        {
            $users = $this -> userManager -> getAll();
            $component = new UserOptions($users);
            $users = $this -> userManager -> toArray($users);
            $userOptions = $component -> render();
            $logins = $this -> loginManager -> toArray($this -> loginManager -> getAll());
            echo $this -> template -> render(
                'HandleAccountsView',
                [
                    'userOptions' => $userOptions,
                    'users' => $users,
                    'login' => $logins
                ]);
        }

        /**
         * Add an account
         *
         * @param array $params The parameters for adding an account.
         * @return void
         */
        public function addAccount(array $params): void
        {
            $this -> userManager -> create($params);
        }

        /**
         * Edit an account
         *
         * @param array $params The parameters for editing an account.
         * @return void
         */
        public function editAccount(array $params): void
        {
            $this -> userManager -> update
            (
                [
                    'idUser' => $params["idUser"],
                    'role' => $params["role"],
                    'firstname' => $params["firstname"],
                    'lastname' => $params["lastname"]
                ]);
            $this -> loginManager -> update
            (
                [
                    'username' => $params["username"],
                    'password' => $params["password"]]);

        }

        /**
         * Delete an account
         *
         * @param array $params The parameters for deleting an account.
         * @return void
         */
        public function deleteAccount(array $params): void
        {
            $this -> userManager -> delete($params);
        }

    }