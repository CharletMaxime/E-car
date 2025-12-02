<?php

    namespace Model\DAO;

    use Model\Entities\Admin;
    use Model\Entities\Apprentice;
    use Model\Entities\Monitor;
    use Model\Entities\User;
    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesDAO\IDAO;
    use Model\Interfaces\InterfacesDAO\IUserDAO;
    use PDO;

    /**
     * Class UserDAO
     *
     * Data Access Object for User entities.
     *
     * @package Model\DAO
     * @autor Maxime Charlet
     */
    class UserDAO implements IDAO, IUserDAO
    {
        private PDO $db;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
        }

        public function create(object $user): void
        {
            $stmt = $this -> db -> prepare(
                'INSERT INTO users (first_name, last_name, grade) VALUES (?, ?, ?)');
            $stmt -> execute([
                                 $user -> getFirstName(),
                                 $user -> getLastName(),
                                 $user -> getGrade() -> value
                             ]);
        }

        public function read(int $id): ?object
        {
            $params = ['iduser' => $id];
            $stmt = $this -> db -> prepare('SELECT * FROM users WHERE IDUser = :iduser');
            $stmt -> execute($params);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $user = $this -> instantiateUser($row);
                return $user;
            }

            else {
                return null;
            }
        }

        function instantiateUser(array $row): ?User
        {
            switch ($row['grade']) {
                case 'ADMIN':
                    $user = new Admin();
                    break;
                case 'MONITOR':
                    $user = new Monitor();
                    break;
                case 'APPRENTICE':
                    $user = new Apprentice();
                    break;
                default:
                    // Unknown grade, cannot instantiate
                    return null;
            }

            $user -> setId((int)$row['IDUser']);
            $user -> setFirstName($row['first_name']);
            $user -> setLastName($row['last_name']);
            $user -> setGrade(UserGrade ::from($row['grade']));
            return $user;
        }

        public function update(object $user): void
        {
            $stmt = $this -> db -> prepare(
                'UPDATE users SET first_name = ?, last_name = ?, grade = ? WHERE IDUser = ?');
            $stmt -> execute([
                                 $user -> getFirstName(),
                                 $user -> getLastName(),
                                 $user -> getGrade() -> value,
                                 $user -> getId()
                             ]);
        }

        public function delete(int $id): void
        {
            $stmt = $this -> db -> prepare('DELETE FROM users WHERE IDUser = ?');
            $stmt -> execute([$id]);
        }

        public function getAll(): array
        {
            $stmt = $this -> db -> query('SELECT * FROM users');
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $users = [];

            foreach ($rows as $row) {
                $user = $this -> instantiateUser($row);
                if ($user !== null) {
                    $users[] = $user;
                }
            }

            return $users;
        }

        public function getApprenticesByIds(array $ids): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM users WHERE IDUser IN (' . implode(',', $ids) . ')');
            $stmt -> execute();
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $users = [];

            foreach ($rows as $row) {
                $user = $this -> instantiateUser($row);
                if ($user !== null) {
                    $users[] = $user;
                }
            }

            return $users;
        }
    }