<?php

    namespace Model\Entities;

    use InvalidArgumentException;
    use Model\Interfaces\InterfacesEntities\CanBeArray;
    use SensitiveParameter;

    /**
     * Model of logins
     * Represents the data for a user login.
     *
     * @author Maxime CHARLET
     */
    class Logins implements CanBeArray
    {
        #region Attributes
        private int|null $IDLogin = null;
        private string $username;
        private string $password;
        private int|null $IDUser = null;
        #endregion

        /**
         * Constructor.
         *
         * Accepts either 'username' and 'password' directly or an array of data by hydration.
         *
         * @param string|null $username
         * @param string|null $password
         * @param array|null $data
         * @throws InvalidArgumentException
         * @author Maxime CHARLET
         */
        public function __construct
        (int|null    $idLogin = null,
         string|null $username = null,
         string|null $password = null,
         array|null  $data = null)
        {
            //If hydrate()
            if ($data) {
                $this -> hydrate($data);
            }
            // if username and password params
            else {
                if (!($username == null && $password == null && $idLogin == null)) {
                    $this -> username = $username;
                    $this -> password = $password;
                    $this -> IDLogin = $idLogin;
                }
            }
        }

        #region Properties

        /**
         * Hydrate the object with data
         *
         * @param array $data
         */
        public function hydrate(array $data): void
        {
            foreach ($data as $key => $value) {
                $method = 'set' . ucfirst($key);
                if (method_exists($this, $method)) {
                    $this -> $method($value);
                }
            }
        }

        /**
         * Get the login ID
         *
         * @return int|null
         */
        public function getIDLogin(): int|null
        {
            return $this -> IDLogin;
        }

        /**
         * Set the login ID
         *
         * @param int $IDLogin
         */
        public function setIDLogin(int $IDLogin): void
        {
            $this -> IDLogin = $IDLogin;
        }

        /**
         * Get the username
         *
         * @return string
         */
        public function getUsername(): string
        {
            return $this -> username;
        }

        /**
         * Set the username
         *
         * @param string $username
         */
        public function setUsername(string $username): void
        {
            if (empty($username)) {
                throw new InvalidArgumentException('Username cannot be empty.');
            }
            $this -> username = $username;
        }

        /**
         * Get the password
         *
         * @return string
         */
        public function getPassword(): string
        {
            return $this -> password;
        }

        /**
         * Set the password
         *
         * @param string $password
         */
        public function setPassword(#[SensitiveParameter] string $password): void
        {
            if (empty($password)) {
                throw new \InvalidArgumentException('Password cannot be empty.');
            }
            $this -> password = $password;
        }

        /**
         * Get the user ID
         *
         * @return int|null
         */
        public function getIDUser(): int|null
        {
            return $this -> IDUser;
        }
        #endregion

        /**
         * Set the user ID
         *
         * @param int $IDUser
         */
        public function setIDUser(int $IDUser): void
        {
            $this -> IDUser = $IDUser;
        }

        public function toArray(): array
        {
            return [
                'IDLogin' => $this -> IDLogin,
                'IDUser' => $this -> IDUser,
                'username' => $this -> username,
            ];
        }
    }
