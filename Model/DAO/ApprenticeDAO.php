<?php

    namespace Model\DAO;

    use Model\Entities\Apprentice;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesDAO\IApprenticeDAO;
    use Model\Interfaces\InterfacesDAO\IDAO;
    use PDO;

    /**
     * Class ApprenticeDAO
     *
     * Data Access Object for Apprentice entities.
     *
     * @package Model\DAO
     * @author Mathis DeSousa
     */
    class ApprenticeDAO implements IDAO, IApprenticeDAO
    {
        private PDO $db;
        private UserDAO $userDAO;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
            $this -> userDAO = new UserDAO($db);
        }

        public function create(object $apprentice): void
        {
            if (!($apprentice instanceof Apprentice)) {
                throw new \InvalidArgumentException('Expected Apprentice instance.');
            }
            $apprentice -> setGrade(UserGrade::APPRENTICE);
            $this -> userDAO -> create($apprentice);
        }

        public function update(object $apprentice): void
        {
            if (!($apprentice instanceof Apprentice)) {
                throw new \InvalidArgumentException('Expected Apprentice instance.');
            }
            $this -> userDAO -> update($apprentice);
        }

        public function delete(int $id): void
        {
            $user = $this -> userDAO -> read($id);
            if ($user instanceof Apprentice) {
                $this -> userDAO -> delete($id);
            }
        }

        public function read(int $id): ?object
        {
            $user = $this -> userDAO -> read($id);
            if ($user instanceof Apprentice) {
                return $user;
            }
            return null;
        }

        public function getAll(): array
        {
            $users = $this -> userDAO -> getAll();
            $apprentices = [];

            foreach ($users as $user) {
                if ($user instanceof Apprentice) {
                    $apprentices[] = $user;
                }
            }

            return $apprentices;
        }

    }
