<?php

    namespace Model\Entities;

    use DateTime;
    use Model\Interfaces\InterfacesEntities\CanBeArray;

    /**
     * Class Lesson
     *
     * Represents a lesson with the associated monitor, apprentice, skills, and feedback.
     *
     * @package Model\Entities
     * @author MaximeCharlet
     */
    class Lesson extends Statable implements CanBeArray
    {

        /**
         * @var DateTime $_start_date The start date and time of the lesson.
         */
        private DateTime $_start_date;

        /**
         * @var int $_idMonitor The ID of the monitor associated with the lesson.
         */
        private readonly int $_idMonitor;

        /**
         * @var int $_idApprentice The ID of the apprentice associated with the lesson.
         */
        private readonly int $_idApprentice;

        /**
         * @var array $_coupleSkillsNote List of skills worked on during the lesson and their notes.
         * Format: array of ['skill' => Skills, 'note' => Qualification]
         */
        private array $_coupleSkillsNote = [];

        /**
         * @var ?array $_listFeedBack The feedback associated with the lesson.
         */
        private ?array $_listFeedBack = [];

        /**
         * Constructor for the Lesson class.
         *
         * @param int $idMonitor The ID of the monitor associated with the lesson.
         * @param int $idApprentice The ID of the apprentice associated with the lesson.
         */
        public function __construct(int $idMonitor, int $idApprentice)
        {
            $this -> _idMonitor = $idMonitor;
            $this -> _idApprentice = $idApprentice;
        }

        public function toArray(): array
        {
            return [
                'id' => $this -> getId(),
                'start_date' => $this -> getStartDate(),
                'idMonitor' => $this -> getIdMonitor(),
                'idApprentice' => $this -> getIdApprentice(),
                'coupleSkillsNote' => $this -> CoupleSkillsNoteToArray(),
                'listFeedBack' => $this -> listFeedbackToArray()
            ];
        }

        /**
         * Gets the start date and time of the lesson.
         *
         * @return DateTime The start date and time of the lesson.
         */
        public function getStartDate(): DateTime
        {
            return $this -> _start_date;
        }

        /**
         * Sets the start date and time of the lesson.
         *
         * @param DateTime $start_date The start date and time to set.
         */
        public function setStartDate(DateTime $start_date): void
        {
            $this -> _start_date = $start_date;
        }

        /**
         * Gets the ID of the monitor associated with the lesson.
         *
         * @return int The ID of the monitor.
         */
        public function getIdMonitor(): int
        {
            return $this -> _idMonitor;
        }

        /**
         * Gets the ID of the apprentice associated with the lesson.
         *
         * @return int The ID of the apprentice.
         */
        public function getIdApprentice(): int
        {
            return $this -> _idApprentice;
        }

        /**
         * Converts the list of skills and their notes worked on during the lesson to an array.
         *
         * @return array The list of skills(Skills enum) and their notes.
         */
        private function CoupleSkillsNoteToArray(): array
        {
            $coupleSkillsNote = $this -> getCoupleSkillsNote();
            $array = [];
            foreach ($coupleSkillsNote as $couple) {
                $array[] = [
                    'skill' => $couple['skill'] -> value,
                    'note' => $couple['note'] -> value
                ];
            }
            return $array;
        }

        /**
         * Gets the list of skills and their notes worked on during the lesson.
         *
         * @return array The list of skills(Skills enum) and their notes.
         */
        public function getCoupleSkillsNote(): array
        {
            return $this -> _coupleSkillsNote;
        }

        /**
         * Sets the list of skills and their notes worked on during the lesson.
         *
         * @param array $coupleSkillsNote The list of skills(Skills enum) and their notes to set.
         */
        public function setCoupleSkillsNote(array $coupleSkillsNote): void
        {
            $this -> _coupleSkillsNote = $coupleSkillsNote;
        }

        /**
         * Converts the list of feedbacks associated with the lesson to an array.
         *
         * @return array The list of feedbacks associated with the lesson.
         */
        private function listFeedbackToArray(): array
        {
            /** @var FeedBack[] $listFeedBack */
            $listFeedBack = $this -> getListFeedBack();
            $array = [];
            foreach ($listFeedBack as $feedback) {
                $array[] = $feedback -> toArray();
            }
            return $array;
        }

        /**
         * Gets the list of feedbacks associated with the lesson.
         *
         * @return ?array The list of feedbacks associated with the lesson.
         */
        public function getListFeedBack(): ?array
        {
            return $this -> _listFeedBack;
        }

        /**
         * Sets the list of feedbacks associated with the lesson.
         *
         * @param ?array $listFeedBack The feedback to set.
         */
        public function setListFeedBack(?array $listFeedBack): void
        {
            $this -> _listFeedBack = $listFeedBack;
        }
    }