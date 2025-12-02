<?php

    namespace Model\Interfaces\InterfacesManagers;


    use Exception;
    use Model\Entities\Logins;

    /**
     * Manages operations related to the login
     * @author Maxime CHARLET
     */
    interface ILoginManager
    {
        /**
         * Create the current user with the password hash.
         * Check if the username given already exists.
         * If not the username with the password hashed are created.
         * If the username exist, throw an exception that echo to change the value of the username.
         * @param Logins $login
         * @return void
         * @throws Exception if the username already exists
         */
        public function create(Logins $login): void;

        /**
         * Delete a username
         * @param string $username
         * @return void
         */
        public function delete(string $username): void;

        /**
         * Update with the method of LoginDAO
         * @param Logins $login
         * @return void
         */
        public function update(array $params): void;

        /**
         * Get by id in the table login
         * @param int $idLogin
         * @return object|null
         * @author Maxime CHARLET
         */
        public function getByIdLogin(int $idLogin): object|null;

        /**
         * Get all the logins
         * @param int $id The id of the user
         * @return Logins The logins with the given user's id.
         */
        public function getByIDUser(int $id): Logins;

        /**
         * Authenticates a user based on password and username.
         * Verify the password
         *
         * @access Public
         * @param string $password The password of the user.
         * @param string $username
         * @return ?Logins if authentication is successful, false otherwise.
         * @note Check if the username exists
         */
        public function authenticate(string $password, string $username): ?Logins;

        /**
         * Get all the logins
         * @return array
         */
        public function getAll();

        /**
         * Get all the logins in an array format
         * @param Logins[] $logins logins The logins to convert
         * @return String[]
         */
        public function toArray(array $logins): array;


    }