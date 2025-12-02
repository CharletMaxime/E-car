<?php

    namespace Model\Interfaces\InterfacesDAO;

    use Model\Enum\Skills;

    interface ILessonDAO extends IDAO
    {
        /**
         * Inserts skills associated with a lesson.
         *
         * @param int $lessonId The ID of the lesson.
         * @param array $skills The skills to be inserted.
         * @return void
         */
        public function insertSkills(int $lessonId, array $skills): void;

        /**
         * Retrieves skills associated with a lesson.
         *
         * @param int $lessonId The ID of the lesson.
         * @return array The skills associated with the lesson.
         */
        public function getSkills(int $lessonId): array;

        /**
         * Deletes skills associated with a lesson.
         *
         * @param int $lessonId The ID of the lesson.
         * @return void
         */
        public function deleteSkills(int $lessonId): void;

        /**
         * Retrieves the ID of a skill based on the skill enum.
         *
         * @param Skills $skill The skill enum.
         * @return int The ID of the skill.
         */
        public function getSkillId(Skills $skill): int;

        /**
         * Retrieves the skill enum based on the skill ID.
         *
         * @param int $idSkill The ID of the skill.
         * @return ?Skills The skill enum if found, null otherwise.
         */
        public function getSkillEnum(int $idSkill): ?Skills;

        /**
         * Retrieves lessons by monitor ID.
         *
         * @param int $id The ID of the monitor.
         * @return array An array of Lesson objects.
         */
        public function getLessonsByUser(int $id): array;

        /**
         * Retrieves lessons by apprentice ID.
         *
         * @return int The ID of the last inserted lesson.
         */
        public function getLastId(): int;
    }