<?php

    namespace Controller;


    use Injector\Injector;
    use League\Plates\Engine;

    /**
     * Controller for Legal View
     *
     * @author Maxime CHARLET
     */
    class LegalController
    {
        private Engine $template;

        /**
         * LegalController constructor.
         */
        public function __construct()
        {
            $this -> template = new Engine('View/Legal');
            $translator = Injector ::getInstance() -> getTranslator();
            $this -> template -> registerFunction('translate', function ($key) use ($translator)
            {
                return $translator -> translate($key);
            });
        }

        /**
         * Render the terms of use
         * @return void
         * @author Maxime CHARLET
         */
        public function termsOfUse(): void
        {
            echo $this -> template -> render('TermsOfUse', [
                'title' => 'Conditions générales d\'utilisation',
                'h1' => 'Conditions générales d\'utilisation'
            ]);
        }

        /**
         * Render the legal mentions
         * @return void
         * @author Maxime CHARLET
         */
        public function legalMentions(): void
        {
            echo $this -> template -> render('LegalMentions');
        }

    }