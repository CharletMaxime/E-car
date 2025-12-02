<?php

    namespace Components;

    use Components\Interface\Component;
    use InvalidArgumentException;
    use Model\Entities\Lesson;
    use Model\Entities\Reservation;
    use Model\Entities\User;

    class CalendarCell extends Component
    {
        /** @var string[] PUBLIC_HOLIDAYS */
        private const PUBLIC_HOLIDAYS = [
            '2024-01-01', // Jour de l'An
            '2024-04-01', // Lundi de Pâques
            '2024-05-01', // Fête du Travail
            '2024-05-08', // Victoire 1945
            '2024-05-09', // Ascension
            '2024-05-20', // Lundi de Pentecôte
            '2024-07-14', // Fête nationale
            '2024-08-15', // Assomption
            '2024-11-01', // Toussaint
            '2024-11-11', // Armistice 1918
            '2024-12-25', // Noël
        ];
        private ?Lesson $lesson;
        private ?Reservation $reservation;
        private string $date;
        private string $time;
        private bool $isHoliday;

        private ?User $monitor;
        private ?User $apprentice;

        /**
         * CalendarCell constructor.
         *
         * @param array $data An array containing 'date', 'time', 'lesson', and 'reservation'.
         * @throws InvalidArgumentException if 'date' or 'time' is not provided.
         */
        public function __construct(array $data)
        {
            parent ::__construct();
            if (empty($data[0]) || empty($data[1])) {
                throw new InvalidArgumentException('Date and time are required.');
            }

            $this -> date = $data[0];
            $this -> time = $data[1];
            $this -> lesson = $data[2] ?? null;
            $this -> reservation = $data[3] ?? null;
            $this -> isHoliday = in_array($this -> date, self::PUBLIC_HOLIDAYS, true);
            $this -> monitor = $data[4] ?? null;
            $this -> apprentice = $data[5] ?? null;
        }

        public function render(): string
        {
            return $this -> generateCellHtml();
        }

        /**
         * Generates the HTML for the calendar cell.
         *
         * @return string The generated HTML for the calendar cell.
         */
        public function generateCellHtml(): string
        {
            $value = '&date=' . urlencode($this -> date) . '&time=' . rawurlencode($this -> time);
            $buttonClass = $this -> isHoliday ? 'btn btn-secondary' : 'btn btn-outline-secondary button-create';
            $disabledClass = $this -> isHoliday ? 'disabled' : '';
            $modalAttributes = $this -> isHoliday ? '' : 'data-bs-toggle="modal" data-bs-target="#createReservationModal"';

            if ($this -> reservation) {
                $value .= '&IDMonitor=' . urlencode($this -> reservation -> getIDMonitor()) . '&IDApprentice=' .
                    urlencode($this -> reservation -> getIDApprentice()) . '&commentaire=' .
                    urlencode($this -> reservation -> getCommentaire()) . '&monitorName=' .
                    urlencode($this -> monitor -> getLastName()) . ' ' . urlencode($this -> monitor -> getFirstName()) .
                    '&apprenticeName=' . urlencode($this -> apprentice -> getLastName()) . ' ' .
                    urlencode($this -> apprentice -> getFirstName());
                $buttonClass = 'btn btn-success button-height';
                $modalAttributes = 'data-bs-toggle="modal" data-bs-target="#actionModal"';
            }
            elseif ($this -> lesson) {
                $value .= '&lessonId=' . urlencode($this -> lesson -> getId()) . '&monitorName=' .
                    urlencode($this -> monitor -> getLastName()) . ' ' . urlencode($this -> monitor -> getFirstName()) .
                    '&apprenticeName=' . urlencode($this -> apprentice -> getLastName()) . ' ' .
                    urlencode($this -> apprentice -> getFirstName());
                $buttonClass = 'btn btn-warning button-details-lesson';
                $modalAttributes = 'data-bs-toggle="modal" data-bs-target="#actionLessonModal"';
            }

            return '<td class="lesson-cell p-1"><a class="hoverScale ' .
                htmlspecialchars($buttonClass) . ' ' . $disabledClass .
                ' m-0 w-100 rounded-5 " value="' . htmlspecialchars($value) . '" ' . $modalAttributes .
                ' ' . '></a></td>';
        }
    }