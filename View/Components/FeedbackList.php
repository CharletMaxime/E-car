<?php

    namespace Components;

    use Components\Interface\Component;
    use Exception;
    use Model\Entities\FeedBack;

    class FeedbackList extends Component
    {
        private array $listFeedbacks;
        private array $apprentices;
        private array $monitors;

        public function __construct(array $data)
        {
            parent ::__construct();
            $this -> listFeedbacks = $data['listFeedbacks'];
            $this -> apprentices = $data['apprentices'];
            $this -> monitors = $data['monitors'];
        }

        /**
         * @throws Exception If the author is not found.
         */
        public function render(): string
        {
            $output = '';
            foreach ($this -> listFeedbacks as $feedback) {
                /** * @var FeedBack $feedback */
                $author = $this -> findAuthor($feedback -> getIdAuthor());
                $authorFirstName = $author -> getFirstName();
                $authorLastName = $author -> getLastName();
                $dateCreation = $feedback -> getDateCreation() -> format('Y-m-d H:i');
                $content = $feedback -> getContent();

                $color = ($author -> getGrade() -> value == 'APPRENTICE') ? 'bg-success' : 'bg-primary';

                $output .= '
                        <div class="card mb-3 ">
                            <div class="card-header d-flex justify-content-between align-items-center ' . $color . '">
                                <span class="text-white">' . $authorFirstName . ' ' . $authorLastName . ' - 
                                <small>' . $this->translator->translate('Posted on') . $dateCreation . '</small></span>
                                <button class="btn btn-outline-dark btn-sm" type="button">M</button>
                            </div>
                            <div class="card-body ChangeThemeToGrey">
                                <p class="card-text">' . $content . '</p>
                            </div>
                        </div>';
            }

            return $output;
        }

        /**
         * @throws Exception If the author is not found.
         */
        private function findAuthor(int $idAuthor)
        {
            foreach ($this -> apprentices as $apprentice) {
                if ($apprentice -> getId() === $idAuthor) {
                    return $apprentice;
                }
            }

            foreach ($this -> monitors as $monitor) {
                if ($monitor -> getId() === $idAuthor) {
                    return $monitor;
                }
            }

            throw new Exception('Author not found');
        }
    }