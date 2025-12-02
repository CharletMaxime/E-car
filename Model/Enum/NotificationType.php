<?php

    namespace Model\Enum;

    enum NotificationType: string
    {
        case NOTIF_EVALUATION_NEEDED = 'Evaluation Needed';
        case NOTIF_LESSON_ADDED = 'Lessons Added';
        case NOTIF_LESSON_DELETED = 'Lessons Deleted';
        case NOTIF_LESSON_UPDATED = 'Lessons Updated';
        case NOTIF_MESSAGE = 'Message';
        case NOTIF_NEW_RESERVATION = 'New Reservation';
        case NOTIF_RESERVATION_ADDED = 'Reservation Added';
        case NOTIF_RESERVATION_DELETED = 'Reservation Deleted';
        case NOTIF_RESERVATION_SOON = 'Reservation Soon';
        case NOTIF_RESERVATION_UPDATED = 'Reservation Updated';
        case NOTIF_FEEDBACK_ADDED = 'Feedback Added';
    }