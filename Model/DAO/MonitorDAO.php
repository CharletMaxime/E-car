<?php

    namespace Model\DAO;

    use InvalidArgumentException;
    use Model\Entities\Monitor;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesDAO\IDAO;
    use Model\Interfaces\InterfacesDAO\IMonitorDAO;
    use PDO;

    /**
     * Class MonitorDAO
     *
     * Data Access Object for Monitor entities.
     *
     * @package Model\DAO
     * @author Maxence Teixeira
     */
    class MonitorDAO implements IDAO, IMonitorDAO
    {
        private PDO $db;

        private UserDAO $userDAO;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
            $this -> userDAO = new UserDAO($db);
        }

        public function create(object $monitor): void
        {
            if (!($monitor instanceof Monitor)) {
                throw new InvalidArgumentException('Expected Monitor instance.');
            }
            $monitor -> setGrade(UserGrade::MONITOR);
            $this -> userDAO -> create($monitor);
        }

        public function update(object $monitor): void
        {
            if (!($monitor instanceof Monitor)) {
                throw new InvalidArgumentException('Expected Monitor instance.');
            }
            $this -> userDAO -> update($monitor);
        }

        public function delete(int $id): void
        {
            $user = $this -> userDAO -> read($id);
            if ($user instanceof Monitor) {
                $this -> userDAO -> delete($id);
            }
        }

        public function read(int $id): ?object
        {
            $user = $this -> userDAO -> read($id);
            return $user;
        }

        public function getAll(): array
        {
            $users = $this -> userDAO -> getAll();
            $monitors = [];

            foreach ($users as $user) {
                if ($user instanceof Monitor) {
                    $monitors[] = $user;
                }
            }

            return $monitors;
        }

    }