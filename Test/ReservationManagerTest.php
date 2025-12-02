<?php

    namespace Test;

    require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
    use DateTime;
    use Model\Entities\Reservation;
    use Model\Interfaces\InterfacesDAO\IReservationDAO;
    use Model\Manager\ReservationManager;
    use PHPUnit\Framework\TestCase;

    class ReservationManagerTest extends TestCase
    {
        private IReservationDAO $reservationDAOMock;
        private ReservationManager $reservationManager;

        public function testGetAllByIdMonitor()
        {
            $this -> reservationDAOMock -> expects($this -> once()) -> method('getAllById') -> willReturn([2]);
            $this -> assertEquals([2], $this -> reservationManager -> getAllById(2));
        }

        public function testGetAllByIdApprentice()
        {

            $this -> reservationDAOMock -> expects($this -> once()) -> method('getAllById') -> willReturn([1]);
            $this -> assertEquals([1], $this -> reservationManager -> getAllById(1));
        }

        public function testRead()
        {
            $expectedReservation = new Reservation(3, 4, new DateTime('2024-11-25 15:00:00'), 'Test reservation');

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('read')
                                        -> with($this -> equalTo(3), $this -> equalTo(4))
                                        -> willReturn($expectedReservation);

            $result = $this -> reservationManager -> read(['IDApprentice' => 3, 'IDMonitor' => 4]);

            $this -> assertEquals($expectedReservation, $result);
        }

        public function testUpdate()
        {
            $params = [
                'eleve' => 3,
                'hiddenMonitorId' => 4,
                'datetime' => '2024-11-25 15:00:00',
                'commentaire' => 'Updated reservation',
                'oldApprenticeId' => 2
            ];

            $expectedReservation = new Reservation(
                $params['eleve'],
                $params['hiddenMonitorId'],
                new DateTime($params['datetime']),
                $params['commentaire']
            );

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('delete')
                                        -> with(
                                            $this -> equalTo($params['oldApprenticeId']),
                                            $this -> equalTo($params['hiddenMonitorId']),
                                            $this -> isInstanceOf(DateTime::class)
                                        );

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('create')
                                        -> with($this -> equalTo($expectedReservation));

            // Appel de la méthode à tester
            $this -> reservationManager -> update($params);
        }

        public function testDelete()
        {
            $params = [
                'IDApprentice' => 3,
                'IDMonitor' => 4,
                'date' => '2024-11-25',
                'time' => '15:00:00'
            ];

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('delete')
                                        -> with(
                                            $this -> equalTo($params['IDApprentice']),
                                            $this -> equalTo($params['IDMonitor']),
                                            $this -> isInstanceOf(DateTime::class)
                                        );

            $this -> reservationManager -> delete($params);
        }

        public function testCreate()
        {
            $params = [
                'apprentice' => 1,
                'hiddenMonitorId' => 2,
                'datetime' => '2024-11-25 15:00:00',
                'comment' => 'New reservation',
            ];

            $expectedReservation = new Reservation(
                1,
                2,
                new DateTime('2024-11-25 15:00:00'),
                'New reservation'
            );

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('create')
                                        -> with($this -> equalTo($expectedReservation));

            $this -> reservationManager -> create($params);
        }

        public function testDeleteWithObject()
        {

            $reservation = $this -> createMock(Reservation::class);
            $reservation -> expects($this -> once())
                         -> method('getIDApprentice')
                         -> willReturn(3);

            $reservation -> expects($this -> once())
                         -> method('getIDMonitor')
                         -> willReturn(4);

            $reservation -> expects($this -> once())
                         -> method('getStartDate')
                         -> willReturn(new DateTime('2024-11-25 15:00:00'));

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('delete')
                                        -> with(
                                            $this -> equalTo(3), // ID de l'apprenti
                                            $this -> equalTo(4), // ID du moniteur
                                            $this -> isInstanceOf(DateTime::class)
                                        );

            $this -> reservationManager -> deleteWithObject($reservation);
        }

        public function testGetAll()
        {
            $reservations = [
                $this -> createMock(Reservation::class),
                $this -> createMock(Reservation::class)
            ];

            $this -> reservationDAOMock -> expects($this -> once())
                                        -> method('getAll')
                                        -> willReturn($reservations);

            $result = $this -> reservationManager -> getAll();

            $this -> assertSame($reservations, $result);
        }

        protected function setUp(): void
        {
            $this -> reservationDAOMock = $this -> createMock(IReservationDAO::class);
            $this -> reservationManager = new ReservationManager($this -> reservationDAOMock);
        }


    }