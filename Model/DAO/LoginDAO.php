<?php

    namespace Model\DAO;

    use Model\Entities\Logins;
    use Model\Interfaces\InterfacesDAO\IDAO;
    use Model\Interfaces\InterfacesDAO\ILoginDAO;
    use PDO;

    class LoginDAO implements IDAO, ILoginDAO
    {
        private PDO $db;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
        }

        public function create(object $object): void
        {
            $sql = 'INSERT INTO logins (IDUser, username, password) VALUES (:idUser, :username, :password)';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute([
                                 'idUser' => $object -> getIdUser(),
                                 'username' => $object -> getUsername(),
                                 'password' => $object -> getPassword()
                             ]);
        }

        public function read(int $id): ?Logins
        {
            $sql = 'SELECT * FROM logins WHERE IDLogin = :idLogin';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute(['idLogin' => $id]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return $row ? $this -> instantiateLogins($row) : null;
        }

        public function instantiateLogins(array $row): Logins
        {
            $logins = new Logins();
            $logins -> setIDLogin((int)$row['IDLogin']);
            $logins -> setIdUser((int)$row['IDUser']);
            $logins -> setUsername($row['username']);
            $logins -> setPassword($row['password']);
            return $logins;
        }


        public function update(object $object): void
        {
            $sql = 'UPDATE logins SET username = :username, password = :password WHERE IDLogin = :id';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute([
                                 'id' => $object -> getIDLogin(),
                                 'username' => $object -> getUsername(),
                                 'password' => $object -> getPassword()
                             ]);
        }

        public function delete(int $idLogin): void
        {
            $sql = 'DELETE FROM logins WHERE IDLogin = :idLogin';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute(['idLogin' => $idLogin]);
        }

        public function getAll(): array
        {
            $sql = 'SELECT * FROM logins';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute();
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $logins = [];
            foreach ($rows as $row) {
                $logins[] = $this -> instantiateLogins($row);
            }
            return $logins;
        }

        public function existsByUsername(string $username): bool
        {
            $sql = 'SELECT COUNT(*) FROM logins WHERE username = :username';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute(['username' => $username]);
            return $stmt -> fetchColumn() > 0;
        }

        public function getByUsername(string $username): ?Logins
        {
            $sql = 'SELECT * FROM logins WHERE username = :username';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute(['username' => $username]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return $row ? $this -> instantiateLogins($row) : null;
        }

        public function getByIDUser(int $idUser): ?Logins
        {
            $sql = 'SELECT * FROM logins WHERE IDUser = :idUser';
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute(['idUser' => $idUser]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return $row ? $this -> instantiateLogins($row) : null;
        }
    }