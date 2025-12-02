<?php

    namespace Components;

    use Components\Interface\Component;

    class NavTabs extends Component
    {
        private array $students;
        private string $typeChart;

        public function __construct(array $students)
        {
            parent ::__construct();
            $this -> students = $students;
            $this -> typeChart = '';
        }

        public function render(): string
        {
            $navTabs = '';
            $tabContent = '</div> <div class="tab-content card-body ChangeThemeToDark" id="testTabContent">';

            foreach ($this -> students as $index => $student) {
                $activeClass = $index === 0 ? 'active' : '';
                $showClass = $index === 0 ? 'show active' : '';
                $tabId = $this -> typeChart . '-chart-' . ($index + 1);
                $tabLabel = htmlspecialchars($student['firstName'] . ' ' . $student['lastName']);
                $ariaSelected = $index === 0 ? 'true' : 'false';

                if ($this -> typeChart !== 'genericApprentice') {
                    $navTabs .= "
                <li class=\"nav-item\" role=\"presentation\">
                    <button class=\"nav-link $activeClass\" id=\"tab-$index\" data-bs-toggle=\"tab\" data-bs-target=\"#$tabId\" type=\"button\" role=\"tab\" aria-controls=\"$tabId\" aria-selected=\"$ariaSelected\">$tabLabel</button>
                </li>";
                }

                $tabContent .= "
            <div class=\"tab-pane fade $showClass\" id=\"$tabId\" role=\"tabpanel\" aria-labelledby=\"tab-$index\">
                <div id=\"" . $this -> typeChart . "Chart" . ($index + 1) . "\"></div>
            </div>";
            }

            if ($this -> typeChart !== 'genericApprentice') {
                $navTabs = '<ul class="nav nav-tabs" id="' . $this -> typeChart . '-tab" role="tablist">' . $navTabs .
                    '</ul>';
            }


            return $navTabs . $tabContent;
        }

        public function getTypeChart(): string
        {
            return $this -> typeChart;
        }

        public function setTypeChart(string $typeChart): void
        {
            $this -> typeChart = $typeChart;
        }
    }