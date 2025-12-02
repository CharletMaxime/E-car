<?php

    namespace Service\Interfaces;

    use Exception;
    use Model\Entities\User;
    use Model\Enum\UserGrade;

    /**
     * Handle the permissions by authorization
     */
    interface ILogService
    {
        /**
         * Check if the user is 'Admin', 'Monitor' or 'Apprentice'
         * @param User $user check the grade of the current user
         * @param UserGrade $userGrade verify the current grade needed
         * @return void
         * @throws Exception
         */
        public function checkUserGrade(User $user, UserGrade $userGrade): void;

        /**
         * Authorize access
         * @param string[] $perm permissions
         * @return bool true if connected and has permissions, false otherwise. Redirected to the login view if not connected
         */
        public function authorize(array $perm): bool;

        /**
         * Check if the user is connected
         * @return void Redirected to the login view if not connected
         */
        public function isLogged(): void;

        /**
         * Check if a password needs a rehash
         * @param string $password the password to check
         * @return bool true if the password needs a rehash, false otherwise
         */
        public function reHashPassword(#[\SensitiveParameter] string $password): bool;

        /**
         * Hash the password at the registration
         * @param string $password password input
         * @return string the hash after algorithm
         */
        public function hashPassword(#[\SensitiveParameter] string $password): string;
    }