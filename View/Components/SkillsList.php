<?php

    namespace Components;

    use Components\Interface\Component;
    use Injector\Injector;
    use Model\Enum\Qualification;
    use Model\Enum\Skills;

    class SkillsList extends Component
    {
        /** @var Skills[] */
        private array $skills;

        /**
         * SkillsList constructor.
         *
         * @param array $data An array containing 'skills'.
         * @param array|null $optionalData Optional data (not used in this case).
         */
        public function __construct(array $data, ?array $optionalData = null)
        {
            parent ::__construct();
            $this -> skills = $data['skills'];
            $this->translator = Injector::getInstance()->getTranslator();
        }

        /**
         * Renders the skills list.
         *
         * @return string The rendered skills list in HTML.
         */
        public function render(): string
        {
            return $this -> generateSkillsList();
        }

        /**
         * Generates a list of HTML list items for a given list of skills.
         *
         * @return string A string containing HTML list items.
         */
        public function generateSkillsList(): string
        {
            /** @var Qualification $qualification */
            /** @var Skills $skill */
            $output = '<ul class="list-group list-group-flush">';
            foreach ($this -> skills as $skillData) {
                $skill = $this->translator->translate($skillData['skill']->value);
                $qualification = $skillData['note'];
                $output .= '<li class="list-group-item d-flex justify-content-between align-items-center">';
                $output .= htmlspecialchars($skill, ENT_QUOTES, 'UTF-8');
                $output .= $this -> createBadgeByQualification($qualification);
                $output .= '</li>';
            }

            $output .= '</ul>';

            return $output;
        }

        /**
         * Creates a badge based on the qualification.
         *
         * @param Qualification $qualification The qualification value.
         * @return string The HTML badge.
         */
        function createBadgeByQualification(Qualification $qualification): string
        {
            // Ensure that $qualification is an instance of the Qualification enumeration
            return match ($qualification) {
                Qualification::ACQUIRED => '<span class="badge bg-primary">'.$this -> translator->translate('Acquired').'</span>',
                Qualification::NOT_ACQUIRED => '<span class="badge bg-danger">'.$this -> translator->translate('Not acquired').'</span>',
                Qualification::PARTIALLY_ACQUIRED => '<span class="badge bg-warning">'.$this -> translator->translate('Partially acquired').'</span>',
                Qualification::ALMOST_ACQUIRED => '<span class="badge bg-info">'.$this -> translator->translate('Almost acquired').'</span>',
                Qualification::PERFECTLY_ACQUIRED => '<span class="badge bg-success">'.$this -> translator->translate('Perfectly acquired').'</span>',
                default => '<span class="badge bg-secondary">'.$this -> translator->translate('Not evaluated').'</span>',
            };
        }
    }