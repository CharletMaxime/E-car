<?php

    namespace Components;

    use Components\Interface\Component;
    use Model\Entities\Apprentice;
    use Model\Entities\Lesson;

    class LessonOptions extends Component
    {
        /** @var Lesson[] $listLessons */
        private array $listLessons;

        /** @var Apprentice[] $listApprentices */
        private array $listApprentices;

        /**
         * LessonOptions constructor.
         *
         * @param array $data An array containing the list of lessons and apprentices.
         */
        public function __construct(array $data)
        {
            parent ::__construct();
            $this -> listLessons = $data['lessons'];
            $this -> listApprentices = $data['apprentices'];
        }

        /**
         * Generates a list of lessons in HTML option elements.
         *
         * @return string The generated list of lessons in HTML.
         */
        public function render(): string
        {
            $listItems = '';
            foreach ($this -> listLessons as $lesson) {
                $apprentice = $this -> findApprenticeById($lesson -> getIdApprentice());
                $listItems .= '<option value="' . htmlspecialchars($lesson -> getId()) .
                    '" class="list-group-item">'.
                    $this->translator->translate('Lesson of').
                    htmlspecialchars($lesson -> getStartDate() -> format('Y-m-d')) .
                    $this->translator->translate('With').
                    htmlspecialchars($apprentice -> getFirstName()) . ' ' .
                    htmlspecialchars($apprentice -> getLastName()) . '</option>';
            }

            return $listItems;
        }

        /**
         * Finds an apprentice by their ID.
         *
         * @param int $id The ID of the apprentice.
         * @return Apprentice|null The apprentice object or null if not found.
         */
        private function findApprenticeById(int $id): ?Apprentice
        {
            foreach ($this -> listApprentices as $apprentice) {
                if ($apprentice -> getId() === $id) {
                    return $apprentice;
                }
            }
            return null;
        }
    }