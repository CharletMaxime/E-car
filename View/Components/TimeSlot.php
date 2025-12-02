<?php

    namespace Components;

    use Components\Interface\Component;

    class TimeSlot extends Component
    {
        private array $timeSlots;

        /**
         * TimeSlot constructor.
         *
         * @param array $data An array containing 'timeSlots'.
         * @param array|null $optionalData Optional data (not used in this case).
         */
        public function __construct(array $data, ?array $optionalData = null)
        {
            parent ::__construct();
            $this -> timeSlots = $this -> generateTimeSlots();
        }

        /**
         * Generates time slots for the current week.
         *
         * @return array An array of time slots.
         */
        private function generateTimeSlots(): array
        {
            $daysOfWeek = [$this -> translator->translate('Monday'),
                           $this -> translator->translate('Tuesday'),
                           $this -> translator->translate('Wednesday'),
                           $this -> translator->translate('Thursday'),
                           $this -> translator->translate('Friday'),
                           $this -> translator->translate('Saturday'),
                           $this -> translator->translate('Sunday')];
            $timeSlots = [];

            foreach ($daysOfWeek as $day) {
                $timeSlots[$day] = [];
                for ($hour = 8; $hour <= 17; $hour++) {
                    $timeSlots[$day][] = sprintf('%02d:00', $hour);
                }
            }

            return $timeSlots;
        }

        /**
         * Renders the time slot options.
         *
         * @return string The rendered time slot options in HTML.
         */
        public function render(): string
        {
            return $this -> generateTimeSlotOptions();
        }

        /**
         * Generates a select component containing time slots.
         *
         * @return string A string containing HTML option elements.
         */
        public function generateTimeSlotOptions(): string
        {
            $options = '';
            foreach ($this -> timeSlots as $day => $slots) {
                $options .= '<optgroup label="' . htmlspecialchars($day) . '">';
                foreach ($slots as $slot) {
                    $options .= '<option value="' . htmlspecialchars($day . ' ' . $slot) . '">' .
                        htmlspecialchars($slot) . '</option>';
                }
                $options .= '</optgroup>';
            }

            return $options;
        }
    }