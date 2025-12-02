<?php

    namespace Model\Interfaces\InterfacesManagers;

    use Model\Entities\Lesson;
    use Model\Entities\User;
    use Model\Enum\UserGrade;

    interface IUserManager
    {

        /**
         * Retrieves all users by grade.
         *
         * @access Public
         * @param UserGrade $grade The grade to filter by.
         * @return array The list of users filtered by grade.
         */
        public function getAllByGrade(UserGrade $grade): array;

        /**
         * Retrieves a user by their ID.
         *
         * @access Public
         * @param int $id The ID of the user.
         * @return User The user with the given ID.
         */
        public function read(int $id): User;

        /**
         * Retrieves all apprentices by monitor ID.
         *
         * @access Public
         * @param Lesson[] $lessons The list of lessons to filter by.
         * @return User[] The list of apprentices with the given monitor ID.
         */
        public function getApprenticesByLessons(array $lessons): array;

        /**
         * Converts a user to an associative array.
         *
         * @param User[] $users The user to convert.
         * @return array The resulting associative array.
         */
        public function toArray(array $users): array;

        /**
         * Retrieves all users.
         *
         * @access Public
         * @return User[] The list of all users.
         */
        public function getAll(): array;

        /**
         * Creates a new user.
         *
         * @param array $params The parameters of the new user.
         * @return void
         */
        public function create(array $params): void;

        /**
         * Updates a user.
         *
         * @param array $params The parameters of the user to update.
         * @return void
         */
        public function update(array $params): void;

        /**
         * Deletes a user.
         *
         * @param array $params The parameters of the user to delete.
         * @return void
         */
        public function delete(array $params): void;

    }