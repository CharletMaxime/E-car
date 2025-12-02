<?php

    namespace Controller\Router\Route;

    use Controller\Router\Route;
    use Controller\UserController;

    class RouteHandleAccounts extends Route
    {
        private UserController $uctrl;

        /**
         * @param UserController $uctrl
         */
        public function __construct(UserController $uctrl)
        {
            parent ::__construct();
            $this -> uctrl = $uctrl;
        }

        public function getRoute(array $params): void
        {
            if ($this -> authorization -> authorize(['ADMIN'])) {
                unset($_SESSION['userData']);
                $this -> uctrl -> displayHandleAccountsView();
            }
            else header('Location: ?action=error&responseCode=404', true, 403);
        }

        public function postRoute(array $params): void
        {
            if (!$this -> authorization -> authorize(['ADMIN'])) {
                header('Location: ?action=error&responseCode=404', true, 403);
            }
            else switch ($params["actionType"]) {
                case "add":
                    $this -> uctrl -> addAccount($params);
                    break;
                case "edit":
                    $this -> uctrl -> editAccount($params);
                    break;
                case "delete":
                    $this -> uctrl -> deleteAccount($params);
                    break;
                case "login":
                    $this -> uctrl -> adminConnexion($params);
                    break;

                default:
                    header("Location: /S3_B1_Papers-Please/index.php?action=handle-accounts");
            }

            header("Location: /S3_B1_Papers-Please/index.php?action=home");
        }
    }