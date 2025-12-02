<?php

namespace Components;

use Components\Interface\Component;
use Model\Entities\Notification;

class NotificationModal extends Component
{
    /** @var string[] $notifications */
    private array $notifications;

    public function __construct(array $data)
    {
        parent ::__construct();
        /** @var Notification $notification */
        foreach ($data as $notification) {
            $notifComponent = new NotificationComponent($notification);
            $this -> notifications[] = $notifComponent -> render();
        }
    }

    public function render(): string
    {
        $html = '<div class="modal fade" id="notificationsModal" tabindex="-1" aria-labelledby="notificationsModalLabel" aria-hidden="true">';
        $html .= '<div class="modal-dialog modal-dialog-scrollable">';
        $html .= '<div class="modal-content">';
        $html .= '<div class="modal-header ChangeThemeToDark">';
        $html .= '<h5 class="modal-title" id="notificationsModalLabel">'.$this -> translator->translate('Notifications').'</h5>';
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        $html .= '</div>';
        $html .= '<div class="modal-body ChangeThemeToDark">';
        $html .= '<div class="list-group">';
        $html .= implode('', $this -> notifications);
        $html .= '</div>';
        $html .= '</div>';
        $html .= '<div class="modal-footer ChangeThemeToDark">';
        $html .= '<button type="button" class="btn btn-secondary ChangeThemeToGrey" data-bs-dismiss="modal">'.$this -> translator->translate('Close').'</button>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}