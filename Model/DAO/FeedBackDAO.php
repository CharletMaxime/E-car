<?php

    namespace Model\DAO;

    use DateTime;
    use Model\Entities\FeedBack;
    use Model\Interfaces\InterfacesDAO\IDAO;
    use Model\Interfaces\InterfacesDAO\IFeedBackDAO;
    use PDO;

    class FeedBackDAO implements IDAO, IFeedBackDAO
    {
        private PDO $db;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
        }

        public function create(object $feedBack): void
        {
            $stmt = $this -> db -> prepare(
                'INSERT INTO feedbacks (IDLesson, Commentary, date_creation, date_last_modification, IDUser) VALUES (?, ?, ?, ?, ?)');
            $stmt -> execute([
                                 $feedBack -> getIdLesson(),
                                 $feedBack -> getContent(),
                                 $feedBack -> getDateCreation() -> format('Y-m-d H:i:s'),
                                 $feedBack -> getDateLastModification() ? $feedBack -> getDateLastModification()
                                                                                    -> format('Y-m-d H:i:s') : null,
                                 $feedBack -> getIdAuthor()
                             ]);
            $feedBack -> setId((int)$this -> db -> lastInsertId());
        }

        public function read(int $id): ?object
        {
            $stmt = $this -> db -> prepare('SELECT * FROM feedbacks WHERE IDFeedback = ?');
            $stmt -> execute([$id]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $feedBack = new FeedBack();
                $feedBack -> setId((int)$row['IDFeedback']);
                $feedBack -> setContent($row['Commentary']);
                $feedBack -> setDateCreation(new DateTime($row['date_creation']));
                if ($row['date_last_modification']) {
                    $feedBack -> setDateLastModification(new DateTime($row['date_last_modification']));
                }
                $feedBack -> setIdAuthor($row['IDUser'] ? (int)$row['IDUser'] : null);
                return $feedBack;
            }

            return null;
        }

        public function update(object $feedBack): void
        {
            $stmt = $this -> db -> prepare(
                'UPDATE feedbacks SET Commentary = ?, date_last_modification = ?, IDUser = ? WHERE IDFeedback = ?');
            $stmt -> execute([
                                 $feedBack -> getContent(),
                                 $feedBack -> getDateLastModification() ? $feedBack -> getDateLastModification()
                                                                                    -> format('Y-m-d H:i:s') : null,
                                 $feedBack -> getIdAuthor(),
                                 $feedBack -> getId()
                             ]);
        }

        public function delete(int $id): void
        {
            $stmt = $this -> db -> prepare('DELETE FROM feedbacks WHERE IDFeedback = ?');
            $stmt -> execute([$id]);
        }

        public function getAll(): array
        {
            $stmt = $this -> db -> query('SELECT * FROM feedbacks');
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $feedbacks = [];

            foreach ($rows as $row) {
                $feedBack = new FeedBack();
                $feedBack -> setId((int)$row['IDFeedback']);
                $feedBack -> setContent($row['Commentary']);
                $feedBack -> setDateCreation(new \DateTime($row['date_creation']));
                if ($row['date_last_modification']) {
                    $feedBack -> setDateLastModification(new \DateTime($row['date_last_modification']));
                }
                $feedBack -> setIdAuthor($row['IDUser'] ? (int)$row['IDUser'] : null);
                $feedbacks[] = $feedBack;
            }

            return $feedbacks;
        }

        public function getLastId(): int
        {
            $stmt = $this -> db -> query('SELECT MAX(IDFeedback) FROM feedbacks');
            return (int)$stmt -> fetchColumn();
        }

        public function getFeedBacksByLesson(int $lessonId): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM feedbacks WHERE IDLesson = ? ORDER BY date_creation');
            $stmt -> execute([$lessonId]);

            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

            $feedbacks = [];
            foreach ($rows as $row) {
                $feedBack = new FeedBack();
                $feedBack -> setId((int)$row['IDFeedback']);
                $feedBack -> setContent($row['Commentary']);
                $feedBack -> setDateCreation(new DateTime($row['date_creation']));
                if ($row['date_last_modification']) {
                    $feedBack -> setDateLastModification(new \DateTime($row['date_last_modification']));
                }
                $feedBack -> setIdAuthor($row['IDUser'] ? (int)$row['IDUser'] : null);
                $feedBack -> setIdLesson($row['IDLesson'] ? (int)$row['IDLesson'] : null);
                $feedbacks[] = $feedBack;
            }

            return $feedbacks;
        }

        public function deleteAllByLesson(int $lessonId): void
        {
            $stmt = $this -> db -> prepare('DELETE FROM feedbacks WHERE IDLesson = ?');
            $stmt -> execute([$lessonId]);
        }


    }