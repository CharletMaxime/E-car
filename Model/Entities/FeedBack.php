<?php

    namespace Model\Entities;

    use DateTime;
    use Model\Interfaces\InterfacesEntities\CanBeArray;

    /**
     * Class FeedBack
     *
     * Represents feedback given by a monitor on a lesson.
     *
     * @package Model\Entities
     * @access Public
     * @author De Sousa Mathis
     */
    class FeedBack extends Statable implements CanBeArray
    {
        /**
         * @var int $_idAuthor The author of the feedback.
         * @AttributeType Model\Monitor
         */
        private int $_idAuthor;

        /**
         * @var string $_contenu The content of the feedback.
         * @AttributeType string
         */
        private string $_contenu;

        /**
         * @var DateTime $_dateCreation The date and time when the feedback was created.
         * @AttributeType DateTime
         */
        private DateTime $_dateCreation;

        /**
         * @var DateTime $_dateLastModification The date and time of the last modification of the feedback.
         */
        private DateTime $_dateLastModification;

        /**
         * @var int $_idLesson The ID of the lesson associated with the feedback.
         */
        private int $_idLesson;

        /**
         * Sets the content of the feedback.
         *
         * @param string $content The content to be set.
         * @access Public
         */
        public function setContent(string $content): void
        {
            $this -> _contenu = $content;
        }

        public function toArray(): array
        {
            return [
                'id' => $this -> getId(),
                'idAuthor' => $this -> getIdAuthor(),
                'content' => $this -> getContent(),
                'dateCreation' => $this -> getDateCreation() -> format('Y-m-d H:i:s'),
                'dateLastModification' => $this -> getDateLastModification() -> format('Y-m-d H:i:s'),
                'idLesson' => $this -> getIdLesson()
            ];
        }

        /**
         * Gets the idAuthor of the feedback.
         *
         * @return int The idAuthor of the feedback.
         * @access Public
         */
        public function getIdAuthor(): int
        {
            return $this -> _idAuthor;
        }

        /**
         * Sets the idAuthor of the feedback.
         *
         * @param int $idAuthor The id to be set.
         * @access Public
         */
        public function setIdAuthor(int $idAuthor): void
        {
            $this -> _idAuthor = $idAuthor;
        }

        /**
         * Gets the content of the feedback.
         *
         * @return string The content of the feedback.
         * @access Public
         */
        public function getContent(): string
        {
            return $this -> _contenu;
        }

        /**
         * Gets the date and time when the feedback was created.
         *
         * @return DateTime The creation date and time.
         * @access Public
         */
        public function getDateCreation(): DateTime
        {
            return $this -> _dateCreation;
        }

        /**
         * Sets the date and time when the feedback was created.
         *
         * @param DateTime $dateCreation The creation date and time to be set.
         * @access Public
         */
        public function setDateCreation(DateTime $dateCreation): void
        {
            $this -> _dateCreation = $dateCreation;
        }

        /**
         * Gets the date and time of the last modification of the feedback.
         *
         * @return DateTime The last modification date and time.
         * @access Public
         */
        public function getDateLastModification(): DateTime
        {
            return $this -> _dateLastModification;
        }

        /**
         * Sets the date and time of the last modification of the feedback.
         *
         * @param DateTime $dateLastModification The last modification date and time to be set.
         * @access Public
         */
        public function setDateLastModification(DateTime $dateLastModification): void
        {
            $this -> _dateLastModification = $dateLastModification;
        }

        /**
         * Gets the ID of the lesson associated with the feedback.
         *
         * @return int The ID of the lesson.
         * @access Public
         */
        public function getIdLesson(): int
        {
            return $this -> _idLesson;
        }

        /**
         * Sets the ID of the lesson associated with the feedback.
         *
         * @param int $idLesson The ID of the lesson to be set.
         * @access Public
         */
        public function setIdLesson(int $idLesson): void
        {
            $this -> _idLesson = $idLesson;
        }
    }