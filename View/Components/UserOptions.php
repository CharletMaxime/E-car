<?php

    namespace Components;

    use Components\Interface\Component;
    use Model\Entities\User;

    /**
     * Class ApprenticeOptions
     *
     * This class generates a list of HTML option elements for a given list of apprentices.
     *
     * @package Components
     */
    class UserOptions extends Component
    {
        /**
         * @var User[] $listUsers An array of Apprentice objects.
         */
        private array $listUsers;

        /**
         * ApprenticeOptions constructor.
         *
         * @param User[] $listUsers An array of Apprentice objects.
         */
        public function __construct(array $listUsers)
        {
            parent ::__construct();
            $this -> listUsers = $listUsers;
        }

        /**
         * Generates a list of HTML option elements for a given list of apprentices.
         *
         * @return string A string containing HTML option elements.
         */
        public function render(): string
        {
            $options = '';
            foreach ($this -> listUsers as $user) {
                $options .= '<option value="' . htmlspecialchars($user -> getId()) . '">' .
                    htmlspecialchars($user -> getFirstName()) . ' ' .
                    htmlspecialchars($user -> getLastName()) . '</option>';
            }

            return $options;
        }
    }