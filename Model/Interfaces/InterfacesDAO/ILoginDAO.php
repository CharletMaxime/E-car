<?php

    namespace Model\Interfaces\InterfacesDAO;

    use Model\Entities\Logins;

    interface ILoginDAO
    {
        public function getAll(): array;

        /**
         * Get a user by the username
         * @param string $username
         * @return array|null
         * @author Maxime CHARLET
         */
        public function getByUsername(string $username): ?Logins;

        /**
         * Verify if there is already a username in the database
         * @param string $username
         * @return bool
         * @author Maxime CHARLET
         */
        public function existsByUsername(string $username): bool;

        /**
         * Get a user by the IDUser
         * @param int $idUser The ID of the user
         * @return array|null The user with the given ID
         */
        public function getByIDUser(int $idUser): ?Logins;

        /**
         * Create a new user in the database
         *
         * @param array $row The login to create
         * @return Logins The created login
         */
        public function instantiateLogins(array $row): Logins;
    }