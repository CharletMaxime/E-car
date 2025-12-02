<?php

    namespace Model\Interfaces\InterfacesEntities;

    interface CanBeArray
    {
        /**
         * Converts an object to an associative array.
         *
         * @access Public
         * @return array The resulting associative array.
         */
        public function toArray(): array;
    }