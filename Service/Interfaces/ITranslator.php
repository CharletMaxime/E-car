<?php

    namespace Service\Interfaces;

    use InvalidArgumentException;

    /**
     * Interface ITranslator
     * Defines a contract for translation services
     *
     * @package Service\Interfaces
     */
    interface ITranslator
    {
        /**
         * Translates a given key into its corresponding string value
         *
         * @param string $key The translation key to look up
         * @return string The translated text
         * @throws InvalidArgumentException If the key is not found
         */
        public function translate(string $key): string;
    }