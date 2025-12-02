<?php

    namespace Model\Manager;


    use Exception;
    use Injector\Injector;
    use Model\Entities\Logins;
    use Model\Interfaces\InterfacesDAO\ILoginDAO;
    use Model\Interfaces\InterfacesManagers\ILoginManager;
    use SensitiveParameter;
    use Service\Interfaces\ILogService;

    /**
     * Manages operations related to the login
     * @author Maxime CHARLET
     */
    class LoginManager implements ILoginManager
    {

        private ILoginDAO $loginDAO;
        private ILogService $logService;

        public function __construct(ILoginDAO $loginDAO = null, ILogService $logService = null)
        {
            if (!$loginDAO) {
                $this -> loginDAO = Injector ::getInstance() -> getLoginDAO();
            }
            else {
                $this -> loginDAO = $loginDAO;
            }

            if (!$logService) {
                $this -> logService = Injector ::getInstance() -> getLogService();
            }
            else {
                $this -> logService = $logService;
            }
        }

        public function create(Logins $login): void
        {
            $username = $login -> getUsername();
            $password = $this -> logService -> hashPassword($login -> getPassword());

            // Verify if the username already exists
            if ($this -> loginDAO -> existsByUsername($username)) {
                throw new Exception("Username already exists");
            }

            // Create the login if username does not exist
            $login -> setPassword($password);
            $this -> loginDAO -> create($login);
        }

        public function delete(string $username): void
        {
            $this -> loginDAO -> delete($username);
        }

        public function update(array $params): void
        {
            $idLogin = $this -> loginDAO -> getByUsername($params['username']) -> getIDLogin();
            $this -> loginDAO -> update(
                new Logins($idLogin, $params['username'], $this -> logService -> hashPassword($params['password'])));
        }

        public function getByIdLogin(int $idLogin): object|null
        {
            return $this -> loginDAO -> read($idLogin);
        }

        public function getByIDUser(int $id): Logins
        {
            return $this -> loginDAO -> getByIDUser($id);
        }

        public function authenticate(#[SensitiveParameter] string $password, string $username): ?Logins
        {
            $loginInfo = $this -> loginDAO -> getByUsername($username);
            // If the username or the password does not exist, return null
            if (!$loginInfo || !password_verify($password, $loginInfo -> getPassword())) {
                return null;
            }

            // Rehash the password if needed
            $this -> logService -> reHashPassword($password);

            // Object logins hydrated
            $logins = new Logins($loginInfo -> getIDLogin(), $loginInfo -> getUsername(), $loginInfo -> getPassword());
            $logins -> setIDUser($loginInfo -> getIDUser());
            return $logins;
        }

        public function getAll(): array
        {
            return $this -> loginDAO -> getAll();
        }

        public function toArray(array $logins): array
        {
            $loginsArray = [];
            /** @var Logins $login */
            foreach ($logins as $login) {
                $loginsArray[] = $login -> toArray();
            }
            return $loginsArray;
        }

    }