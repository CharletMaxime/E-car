<?php

    namespace Service\Interfaces;

    use DateMalformedStringException;

    /**
     * Interface IGenerateTemplate
     *
     * This interface provides a method for generating a template.
     *
     * @package Service\Interfaces
     */
    interface IGenerateTemplate
    {
        /**
         * Checks notifications for a specific user.
         *
         * @return string The rendered notification modal if notifications exist, otherwise an empty string.
         * @throws DateMalformedStringException
         */
        public function checkNotifications(): string;

    }