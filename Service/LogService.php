<?php

    namespace Service;

    use Exception;
    use Model\Entities\User;
    use Model\Enum\UserGrade;
    use Service\Interfaces\ILogService;

    /**
     * Handle the permissions by authorization
     */
    class LogService implements ILogService
    {
        public function checkUserGrade(User $user, UserGrade $userGrade): void
        {
            if ($user -> getGrade() !== $userGrade) {
                throw new Exception('Accès non autorisé');
            }
        }

        public function authorize(array $perm): bool
        {

            if ($_SESSION['isConnected']) {
                return (
                    in_array($_SESSION['userData']['grade'], $perm) ||
                    in_array($_SESSION['adminData']['grade'], $perm));
            }
            header('Location: index.php?action=login');
            return false;
        }

        public function isLogged(): void
        {
            $bool = $_SESSION['isConnected'] ?? false;
            if (!$bool) {
                header('Location: index.php?action=login');
                exit();
            }
        }

        public function reHashPassword(#[\SensitiveParameter] string $password): bool
        {
            if (password_needs_rehash(!password_hash($password, PASSWORD_ARGON2ID), PASSWORD_ARGON2ID)) {
                $this -> hashPassword($password);
                return true;
            }
            return false;
        }

        public function hashPassword(#[\SensitiveParameter] string $password): string
        {
            return password_hash($password, PASSWORD_ARGON2ID);
        }
    }