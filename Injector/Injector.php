<?php

    namespace Injector;

    use Database\Database;
    use Model\DAO\AdminDAO;
    use Model\DAO\FeedBackDAO;
    use Model\DAO\LessonDAO;
    use Model\DAO\LoginDAO;
    use Model\DAO\MonitorDAO;
    use Model\DAO\NotificationDAO;
    use Model\DAO\ReservationDAO;
    use Model\DAO\UserDAO;
    use Model\Interfaces\InterfacesDAO\IAdminDAO;
    use Model\Interfaces\InterfacesDAO\IFeedBackDAO;
    use Model\Interfaces\InterfacesDAO\ILessonDAO;
    use Model\Interfaces\InterfacesDAO\ILoginDAO;
    use Model\Interfaces\InterfacesDAO\IMonitorDAO;
    use Model\Interfaces\InterfacesDAO\INotificationDAO;
    use Model\Interfaces\InterfacesDAO\IReservationDAO;
    use Model\Interfaces\InterfacesDAO\IUserDAO;
    use Model\Interfaces\InterfacesManagers\IFeedBackManager;
    use Model\Interfaces\InterfacesManagers\ILessonManager;
    use Model\Interfaces\InterfacesManagers\ILoginManager;
    use Model\Interfaces\InterfacesManagers\IMonitorManager;
    use Model\Interfaces\InterfacesManagers\INotificationManager;
    use Model\Interfaces\InterfacesManagers\IReservationManager;
    use Model\Interfaces\InterfacesManagers\IUserManager;
    use Model\Manager\FeedBackManager;
    use Model\Manager\LessonManager;
    use Model\Manager\LoginManager;
    use Model\Manager\MonitorManager;
    use Model\Manager\NotificationManager;
    use Model\Manager\ReservationManager;
    use Model\Manager\UserManager;
    use PDO;
    use Service\CheckReservations;
    use Service\GenerateTemplate;
    use Service\Interfaces\ICheckReservations;
    use Service\Interfaces\IGenerateTemplate;
    use Service\Interfaces\ILogService;
    use Service\Interfaces\ITranslator;
    use Service\LogService;
    use Service\Translator;

    /**
     * Class Injector
     *
     * This class is responsible for providing instances of various DAOs and Managers.
     * It follows the Singleton design pattern to ensure only one instance of the Injector exists.
     */
    class Injector
    {
        /**
         * @var Injector The single instance of the Injector class.
         */
        private static Injector $instance;

        /**
         * @var PDO The PDO instance for database connection.
         */
        private PDO $db;

        /**
         * Private constructor to prevent direct instantiation.
         * Initializes the PDO instance for database connection.
         */
        private function __construct()
        {
            $this->db = Database::getInstance()->getPdo();
        }

        /**
         * Returns the single instance of the Injector class.
         *
         * @return Injector The single instance of the Injector class.
         */
        public static function getInstance(): Injector
        {
            return Injector::$instance ??= new Injector();
        }

        /**
         * Returns an instance of AdminDAO.
         *
         * @return IAdminDAO An instance of AdminDAO.
         */
        public function getAdminDAO(): IAdminDAO
        {
            return new AdminDAO($this->db);
        }

        /**
         * Returns an instance of FeedBackDAO.
         *
         * @return IFeedBackDAO An instance of FeedBackDAO.
         */
        public function getFeedBackDAO(): IFeedBackDAO
        {
            return new FeedBackDAO($this->db);
        }

        /**
         * Returns an instance of LessonDAO.
         *
         * @return ILessonDAO An instance of LessonDAO.
         */
        public function getLessonDAO(): ILessonDAO
        {
            return new LessonDAO($this->db);
        }

        /**
         * Returns an instance of MonitorDAO.
         *
         * @return IMonitorDAO An instance of MonitorDAO.
         */
        public function getMonitorDAO(): IMonitorDAO
        {
            return new MonitorDAO($this->db);
        }

        /**
         * Returns an instance of UserDAO.
         *
         * @return IUserDAO An instance of UserDAO.
         */
        public function getUserDAO(): IUserDAO
        {
            return new UserDAO($this->db);
        }

        public function getLoginDAO(): ILoginDAO
        {
            return new LoginDAO($this->db);
        }

        /**
         * Returns an instance of FeedBackManager.
         *
         * @return IFeedBackManager An instance of FeedBackManager.
         */
        public function getFeedBackManager(): IFeedBackManager
        {
            return new FeedBackManager();
        }

        /**
         * Returns an instance of LessonManager.
         *
         * @return ILessonManager An instance of LessonManager.
         */
        public function getLessonManager(): ILessonManager
        {
            return new LessonManager();
        }

        /**
         * Returns an instance of MonitorManager.
         *
         * @return IMonitorManager An instance of MonitorManager.
         */
        public function getMonitorManager(): IMonitorManager
        {
            return new MonitorManager();
        }

        /**
         * Returns an instance of UserManager.
         *
         * @return IUserManager An instance of UserManager.
         */
        public function getUserManager(): IUserManager
        {
            return new UserManager();
        }

        /**
         * Returns an instance of ReservationManager.
         *
         * @return IReservationManager An instance of ReservationManager.
         */
        public function getReservationManager(): IReservationManager
        {
            return new ReservationManager();
        }

        /**
         * Returns an instance of ReservationDAO.
         *
         * @return IReservationDAO An instance of ReservationDAO.
         */
        public function getReservationDAO(): IReservationDAO
        {
            return new ReservationDAO($this->db);
        }

        /**
         * Returns an instance of NotificationDAO.
         *
         * @return INotificationDAO An instance of NotificationDAO.
         */
        public function getNotificationDAO(): INotificationDAO
        {
            return new NotificationDAO($this->db);
        }

        /**
         * Returns an instance of NotificationManager.
         *
         * @return INotificationManager An instance of NotificationManager.
         */
        public function getNotificationManager(): INotificationManager
        {
            return new NotificationManager();
        }

        /**
         * Returns an instance of LoginManager
         * @return ILoginManager
         * @author Maxime CHARLET
         */
        public function getLoginManager(): ILoginManager
        {
            return new LoginManager();
        }

        /**
         * Returns an instance of CheckReservations service.
         *
         * @return ICheckReservations An instance of CheckReservations service.
         */
        public function getCheckReservationsService(): ICheckReservations
        {
            return new CheckReservations();
        }

        /**
         * Returns an instance of GenerateTemplate service.
         *
         * @return IGenerateTemplate An instance of GenerateTemplate service.
         */
        public function getGenerateTemplateService(): IGenerateTemplate
        {
            return new GenerateTemplate();
        }

        /**
         * Returns an instance of LogService.
         *
         * @return ILogService An instance of LogService.
         */
        public function getLogService(): ILogService
        {
            return new LogService();
        }

        /**
         * Returns an instance of Translator service.
         *
         * @return ITranslator An instance of Translator service.
         */
        public function getTranslator(): ITranslator
        {
            return new Translator();
        }
    }