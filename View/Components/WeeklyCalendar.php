<?php

    namespace Components;

    use Components\Interface\Component;
    use DateMalformedStringException;
    use DateTime;
    use Model\Entities\Apprentice;
    use Model\Entities\Lesson;
    use Model\Entities\Monitor;
    use Model\Entities\Reservation;
    use Model\Entities\User;

    /**
     * Class WeeklyCalendar
     *
     * This class generates a weekly calendar in HTML format.
     *
     * @package Components
     */
    class WeeklyCalendar extends Component
    {
        /**
         * @var int $week The week number.
         */
        private int $week;

        /**
         * @var string[] $daysOfWeek An array of days of the week.
         */
        private array $daysOfWeek;

        /**
         * @var string[] $hours An array of hours in a day.
         */
        private array $hours;

        /**
         * @var CalendarCell[] $cells An array of CalendarCell objects.
         */
        private array $cells;

        /**
         * WeeklyCalendar constructor.
         *
         * @param array $data An array containing 'week', 'reservations', and 'lessons'.
         * @throws DateMalformedStringException
         */
        public function __construct(array $data)
        {
            parent ::__construct();
            $this -> week = $data['week'] ?? 0;
            $this -> daysOfWeek = [$this -> translator->translate('Monday'),
                $this -> translator->translate('Tuesday'),
                $this -> translator->translate('Wednesday'),
                $this -> translator->translate('Thursday'),
                $this -> translator->translate('Friday'),
                $this -> translator->translate('Saturday'),
                $this -> translator->translate('Sunday')];
            $this -> hours = ["08:00", "09:00", "10:00", "11:00", "12:00", "13:00", "14:00", "15:00", "16:00", "17:00"];
            $this -> cells = [];

            $this -> initializeCells($data['reservations'], $data['lessons'], $data['users']);
        }

        /**
         * Initializes the calendar cells with reservations and lessons.
         *
         * @param Reservation[] $reservations An array of Reservation objects.
         * @param Lesson[] $lessons An array of Lesson objects.
         * @throws DateMalformedStringException If the date string is malformed.
         */
        private function initializeCells(array $reservations, array $lessons, array $users): void
        {
            $currentDate = new DateTime();
            $daysOffset = $this -> week * 7;
            $startOfWeek = clone $currentDate;
            $startOfWeek -> modify('monday this week');
            $startOfWeek -> modify("$daysOffset days");

            foreach ($this -> hours as $hour) {
                for ($i = 0; $i < 7; $i++) {
                    $date = clone $startOfWeek;
                    $date -> modify("+$i day");
                    $dateTime = $date -> format('Y-m-d') . ' ' . $hour;

                    $lesson = $this -> findLesson($lessons, $dateTime);
                    $reservation = $this -> findReservation($reservations, $dateTime);

                    if ($lesson) {
                        $monitor = $this -> findMonitorLesson($lesson, $users);
                        $apprentice = $this -> findApprenticeLesson($lesson, $users);
                    }
                    elseif ($reservation) {
                        $monitor = $this -> findMonitorReservation($reservation, $users);
                        $apprentice = $this -> findApprenticeReservation($reservation, $users);
                    }

                    $this -> cells[] = new CalendarCell(
                        [$date -> format('Y-m-d'), $hour, $lesson, $reservation, $monitor, $apprentice]);
                }
            }
        }

        /**
         * Finds a lesson by its date and time.
         *
         * @param Lesson[] $lessons An array of Lesson objects.
         * @param string $dateTime The date and time string.
         * @return Lesson|null The Lesson object or null if not found.
         */
        private function findLesson(array $lessons, string $dateTime): ?Lesson
        {
            $lesson = null;
            $i = 0;
            $found = false;
            while ($i < count($lessons) && !$found) {
                if ($lessons[$i] -> getStartDate() -> format('Y-m-d H:i') === $dateTime) {
                    $lesson = $lessons[$i];
                    $found = true;
                }
                $i++;
            }
            return $lesson;
        }

        /**
         * Finds a reservation by its date and time.
         *
         * @param Reservation[] $reservations An array of Reservation objects.
         * @param string $dateTime The date and time string.
         * @return Reservation|null The Reservation object or null if not found.
         */
        private function findReservation(array $reservations, string $dateTime): ?Reservation
        {
            $reservation = null;
            $i = 0;
            $found = false;
            while ($i < count($reservations) && !$found) {
                if ($reservations[$i] -> getStartDate() -> format('Y-m-d H:i') === $dateTime) {
                    $reservation = $reservations[$i];
                    $found = true;
                }
                $i++;
            }
            return $reservation;
        }

        /**
         * Finds a monitor by their date and time.
         *
         * @param Lesson $lesson The Lesson object.
         * @param User[] $users An array of User objects.
         * @return User The Monitor object.
         */
        private function findMonitorLesson(Lesson $lesson, array $users): User
        {
            $result = null;
            $i = 0;
            $found = false;
            while ($i < count($users) && !$found) {
                if ($users[$i] -> getId() === $lesson -> getIdMonitor()) {
                    $result = $users[$i];
                    $found = true;
                }
                $i++;
            }
            return $result;
        }

        /**
         * Finds an apprentice by their date and time.
         *
         * @param Lesson $lesson The Lesson object.
         * @param array $users An array of User objects.
         * @return Apprentice The Apprentice object.
         */
        private function findApprenticeLesson(Lesson $lesson, array $users): Apprentice
        {
            $result = null;
            $i = 0;
            $found = false;
            while ($i < count($users) && !$found) {
                if ($users[$i] -> getId() === $lesson -> getIdApprentice()) {
                    $result = $users[$i];
                    $found = true;
                }
                $i++;
            }
            return $result;
        }

        /**
         * Finds a monitor by their date and time.
         *
         * @param Reservation $reservation The Reservation object.
         * @param array $users An array of User objects.
         * @return Monitor The Monitor object.
         */
        private function findMonitorReservation(Reservation $reservation, array $users): Monitor
        {
            $result = null;
            $i = 0;
            $found = false;
            while ($i < count($users) && !$found) {
                if ($users[$i] -> getId() === $reservation -> getIdMonitor()) {
                    $result = $users[$i];
                    $found = true;
                }
                $i++;
            }
            return $result;
        }

        /**
         * Finds an apprentice by their date and time.
         *
         * @param Reservation $reservation The Reservation object.
         * @param array $users An array of User objects.
         * @return Apprentice The Apprentice object.
         */
        private function findApprenticeReservation(Reservation $reservation, array $users): Apprentice
        {
            $result = null;
            $i = 0;
            $found = false;
            while ($i < count($users) && !$found) {
                if ($users[$i] -> getId() === $reservation -> getIdApprentice()) {
                    $result = $users[$i];
                    $found = true;
                }
                $i++;
            }
            return $result;
        }

        /**
         * Renders the weekly calendar.
         *
         * @return string The rendered weekly calendar in HTML.
         */
        public function render(): string
        {
            return $this -> generateWeeklyCalendar();
        }

        /**
         * Generates a weekly calendar in HTML format.
         *
         * @return string The generated weekly calendar in HTML.
         */
        public function generateWeeklyCalendar(): string
        {
            $calendarHtml = '<div class="table-responsive p-0 pe-3 m-0 rounded-3 changeThemeToDark">';
            $calendarHtml .= '<table class="table table-borderless ">';
            $calendarHtml .= '<thead class="table-white">';
            $calendarHtml .= '<tr> <th id="case-vide"> <div>  <a href="/S3_B1_Papers-Please/index.php?action=home&week=' .
                ($this -> week - 1) .
                '" class="btn btn-white fs-3 material-symbols-outlined p-0">chevron_left</a> <a href="/S3_B1_Papers-Please/index.php?action=home&week=' .
                ($this -> week + 1) .
                '" class="btn btn-white fs-3 material-symbols-outlined p-0">chevron_right</a> </div> </th>';

            foreach ($this -> daysOfWeek as $day) {
                $calendarHtml .= '<th class="title-width fs-5">' . htmlspecialchars($day) . '</th>';
            }
            $calendarHtml .= '</tr></thead><tbody>';

            foreach ($this -> hours as $hour) {
                $calendarHtml .= '<tr>';
                $calendarHtml .= '<td class="hour-cell fs-5">' . htmlspecialchars($hour) . '</td>';

                for ($i = 0; $i < 7; $i++) {
                    $cellIndex = $i + array_search($hour, $this -> hours) * 7;
                    $calendarHtml .= $this -> cells[$cellIndex] -> generateCellHtml();
                }
                $calendarHtml .= '</tr>';
            }

            $calendarHtml .= '</tbody></table></div>';
            return $calendarHtml;
        }


    }