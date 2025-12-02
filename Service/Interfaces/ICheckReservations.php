<?php

    namespace Service\Interfaces;

    /**
     * Interface ICheckReservations
     *
     * This interface provides a method for checking and processing reservations.
     *
     * @package Service\Interfaces
     */
    interface ICheckReservations
    {

        /**
         * Checks and processes reservations, creating lessons for past reservations.
         *
         * @return void
         */
        public function checkReservations(): void;

    }