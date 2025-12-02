<?php

    namespace Components;

    use Components\Interface\Component;
    use Model\Entities\Notification;

    class NotificationComponent extends Component
    {
        private Notification $notif;

        public function __construct(Notification $notif)
        {
            parent ::__construct();
            $this -> notif = $notif;
        }

        /**
         * @inheritDoc
         */
        public function render(): string
        {
            $notif = $this -> notif;
            $iconMap = [
                'Evaluation Needed' => ['icon' => 'bi-patch-question', 'color' => 'bg-danger'],
                'Lessons Added' => ['icon' => 'bi-bookmark-plus', 'color' => 'bg-success'],
                'Lessons Deleted' => ['icon' => 'bi-bookmark-x', 'color' => 'bg-danger'],
                'Lessons Updated' => ['icon' => 'bi-pencil-square', 'color' => 'bg-warning'],
                'Message' => ['icon' => 'bi-envelope', 'color' => 'bg-primary'],
                'New Reservation' => ['icon' => 'bi-calendar-plus', 'color' => 'bg-success'],
                'Reservation Added' => ['icon' => 'bi-calendar-check', 'color' => 'bg-success'],
                'Reservation Deleted' => ['icon' => 'bi-calendar-x', 'color' => 'bg-danger'],
                'Reservation Soon' => ['icon' => 'bi-alarm', 'color' => 'bg-warning'],
                'Reservation Updated' => ['icon' => 'bi-calendar-event', 'color' => 'bg-warning'],
                'Feedback Added' => ['icon' => 'bi-chat-dots', 'color' => 'bg-primary'],
            ];

            $icon = $iconMap[$notif -> getTypeNotification() -> value]['icon'] ?? 'bi-question-circle';
            $color = $iconMap[$notif -> getTypeNotification() -> value]['color'] ?? 'text-secondary';
            $seenStatus = $notif -> isSeen() ? 'Oui' : 'Non';

            $html = '<div class="card rounded shadow my-2 text-white w-100 ' . $color . '" style="width: 18rem;">';
            $html .= '<div class="card-body">';
            $html .= '<h5 class="card-title bi ' . $icon . ' mb-2" style="font-size: 32px;">    ' .
                $this -> translator->translate($notif -> getTypeNotification() -> value) . '</h5>';
            $html .= '<p class="card-text">';
            $html .= 'Date : <strong>' . $notif -> getDateNotification() -> format('Y-m-d H:i:s') . '</strong><br>';
            $html .= '</p>';
            //$html .= '<a href="#" class="btn btn-light">Voir les détails</a>';
            $html .= '</div>';
            $html .= '</div>';

            return $html;
        }

        public function getNotificationType(string $value): string
        {
            $notif = $this -> notif;
            $iconMap = [
                'Evaluation Needed' => 'Evaluation nécessaire',
                'Lessons Added' => 'Leçon ajoutée',
                'Lessons Deleted' => 'Leçon supprimée',
                'Lessons Updated' => 'Leçon mise à jour',
                'Message' => 'Message',
                'New Reservation' => 'Nouvelle réservation',
                'Reservation Added' => 'Réservation ajoutée',
                'Reservation Deleted' => 'Réservation supprimée',
                'Reservation Soon' => 'Réservation proche',
                'Reservation Updated' => 'Réservation mise à jour',
                'Feedback Added' => 'Feedback ajouté',
            ];
            return $iconMap[$value] ?? 'Inconnu';
        }
    }