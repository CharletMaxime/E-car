<?php

    namespace Model\Interfaces\InterfacesDAO;

    use Model\Entities\User;

    /**
     * Interface IUserDAO
     *
     * Interface for UserDAO class.
     *
     * @package Model\Interfaces\InterfacesDAO
     * @autor Maxime Charlet
     */
    interface IUserDAO
    {
        /**
         * Instantiates a User object based on the grade.
         *
         * @param array $row The database row.
         * @return ?User The instantiated User object or null.
         */
        public function instantiateUser(array $row): ?User;


        /**
         * Retrieves all users from the database.
         *
         * @params array $ids The list of user IDs to retrieve.
         *
         * @return User[]|null The list of all users or null if no users are found.
         */
        public function getApprenticesByIds(array $ids): ?array;


    }