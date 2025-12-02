<?php

    namespace Model\Manager;

    use Injector\Injector;
    use InvalidArgumentException;
    use Model\DAO\UserDAO;
    use Model\Entities\Admin;
    use Model\Entities\Apprentice;
    use Model\Entities\Lesson;
    use Model\Entities\Monitor;
    use Model\entities\User;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesDAO\IUserDAO;
    use Model\Interfaces\InterfacesManagers\IUserManager;

    /**
     * Class UserManager
     *
     * Manages operations related to users.
     *
     * @package Manager
     * @access Public
     * @author Mathis DeSousa
     */
    class UserManager implements IUserManager
    {
        /**
         * @var UserDAO $userDAO The DAO for user operations.
         */
        private IUserDAO $userDAO;

        /**
         * Class constructor.
         *
         * Initializes the database connection and the user DAO.
         *
         * @return void
         */
        public function __construct()
        {
            $this -> userDAO = Injector ::getInstance() -> getUserDAO();
        }

        public function getAllByGrade(UserGrade $grade): array
        {
            return array_filter($this -> userDAO -> getAll(), function ($user) use ($grade)
            {
                return $user -> getGrade() -> value == $grade -> value;
            });
        }

        public function getAll(): array
        {
            return $this -> userDAO -> getAll();
        }

        public function getApprenticesByLessons(array $lessons): array
        {
            return $this -> userDAO -> getApprenticesByIds(array_map(function ($lesson)
            {
                /** @var Lesson $lesson */
                return $lesson -> getIdApprentice();
            }, $lessons));
        }

        public function toArray(array $users): array
        {
            $usersArray = [];
            /** @var User $user */
            foreach ($users as $user) {
                $usersArray[] = $user -> toArray();
            }
            return $usersArray;
        }

        public function update(array $params): void
        {
            $user = $this -> userDAO -> read((int)$params['idUser']);
            $user -> setFirstName($params['firstname']);
            $user -> setLastName($params['lastname']);
            $user -> setGrade(UserGrade ::from(strtoupper($params['role'])));
            $this -> userDAO -> update($user);
        }

        public function read(int $id): User
        {
            return $this -> userDAO -> read($id);
        }

        public function delete(array $params): void
        {
            $this -> userDAO -> delete((int)$params['idUser']);
        }

        public function create(array $params): void
        {
            $user = match ($params['role']) {
                'monitor' => new Monitor(),
                'apprentice' => new Apprentice(),
                'admin' => new Admin(),
                default => throw new InvalidArgumentException('Invalid role: ' . $params['role']),
            };

            $user -> setFirstName($params['firstname']);
            $user -> setLastName($params['lastname']);
            $user -> setGrade(UserGrade ::from(strtoupper($params['role'])));
            $this -> userDAO -> create($user);
        }
    }
