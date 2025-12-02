<?php

    namespace Service;


    use Components\NotificationModal;
    use Injector\Injector;
    use League\Plates\Engine;
    use Model\Interfaces\InterfacesManagers\INotificationManager;
    use Service\Interfaces\IGenerateTemplate;

    class GenerateTemplate implements IGenerateTemplate
    {
        private Engine $template;
        private INotificationManager $notificationManager;

        public function __construct()
        {
            $this -> notificationManager = Injector ::getInstance() -> getNotificationManager();
            $this -> template = new Engine('View');
        }

        public function checkNotifications(): string
        {
            $listNotifications = $this -> notificationManager -> getNotificationsByUserId(
                $_SESSION['userData']['IDUser']);
            if (count($listNotifications) > 0) {
                $nmodal = new NotificationModal($listNotifications);
                return $nmodal -> render();
            }
            return '';
        }

    }