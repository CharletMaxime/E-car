<?php

    namespace Model\Entities;

    use Model\Enum\UserGrade;
    use Model\Interfaces\InterfacesEntities\CanBeArray;

    /**
     * Abstract class representing a User entity.
     *
     * @package Model\Entities
     * @access Public
     * @author Corentin Legrand
     */
    abstract class User implements CanBeArray
    {
        /**
         * The unique identifier for the user.
         *
         * @var int
         */
        private int $_id;

        /**
         * The first name of the user.
         *
         * @var string
         */
        private string $_firstName;

        /**
         * The last name of the user.
         *
         * @var string
         */
        private string $_lastName;

        /**
         * The grade of the user.
         *
         * @var UserGrade
         */
        private UserGrade $_grade;

        /**
         * Converts the user to an associative array.
         *
         * @return array The resulting associative array.
         */
        public function toArray(): array
        {
            return [
                'id' => $this -> getId(),
                'firstName' => $this -> getFirstName(),
                'lastName' => $this -> getLastName(),
                'grade' => $this -> getGrade() -> value
            ];
        }

        /**
         * Gets the ID of the user.
         *
         * @return int The user's ID.
         */
        public function getId(): int
        {
            return $this -> _id;
        }

        /**
         * Sets the ID of the user.
         *
         * @param int $id The user's ID.
         */
        public function setId(int $id): void
        {
            $this -> _id = $id;
        }

        /**
         * Gets the first name of the user.
         *
         * @return string The user's first name.
         */
        public function getFirstName(): string
        {
            return $this -> _firstName;
        }

        /**
         * Sets the first name of the user.
         *
         * @param string $firstName The user's first name.
         */
        public function setFirstName(string $firstName): void
        {
            $this -> _firstName = $firstName;
        }

        /**
         * Gets the last name of the user.
         *
         * @return string The user's last name.
         */
        public function getLastName(): string
        {
            return $this -> _lastName;
        }

        /**
         * Sets the last name of the user.
         *
         * @param string $lastName The user's last name.
         */
        public function setLastName(string $lastName): void
        {
            $this -> _lastName = $lastName;
        }

        /**
         * Gets the grade of the user.
         *
         * @return UserGrade The user's grade.
         */
        public function getGrade(): UserGrade
        {
            return $this -> _grade;
        }

        /**
         * Sets the grade of the user.
         *
         * @param UserGrade $grade The user's grade.
         */
        public function setGrade(UserGrade $grade): void
        {
            $this -> _grade = $grade;
        }
    }