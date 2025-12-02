<?php

    namespace Model\entities;

    /**
     * This class is the parent class of all the statable entities.
     *
     * @access Public
     * @package Model\entities
     * @author Maxime Charlet
     */
    abstract class Statable
    {
        /**
         * The ID of the stat.
         *
         * @var int
         */
        private int $_id;

        /**
         * Gets the ID of the stat.
         *
         * @access Public
         * @return int The ID of the stat.
         */
        public function getId(): int
        {
            return $this -> _id;
        }

        /**
         * Sets the ID of the stat.
         *
         * @access Public
         * @param int $id The ID to set.
         * @return void
         */
        public function setId(int $id): void
        {
            $this -> _id = $id;
        }


    }