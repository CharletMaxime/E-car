<?php

    namespace Model\DAO;

    use DateTime;
    use Model\Entities\Lesson;
    use Model\Enum\Qualification;
    use Model\Enum\Skills;
    use Model\Interfaces\InterfacesDAO\ILessonDAO;
    use PDO;

    /**
     * Class LessonDAO
     *
     * Data Access Object for Lesson entities.
     *
     * @package Model\DAO
     * @author Mathis DeSousa
     */
    class LessonDAO implements ILessonDAO
    {
        private PDO $db;

        public function __construct(PDO $db)
        {
            $this -> db = $db;
        }

        public function create(object $lesson): void
        {
            $stmt = $this -> db -> prepare(
                'INSERT INTO lessons (start_date, IDMonitor, IDApprentice) VALUES (?, ?, ?)');
            $stmt -> execute([
                                 $lesson -> getStartDate() -> format('Y-m-d H:i:s'),
                                 $lesson -> getIdMonitor(),
                                 $lesson -> getIdApprentice(),
                             ]);

            // Retrieve the ID of the inserted lesson
            $lessonId = $this -> db -> lastInsertId();
            $lesson -> setId($lessonId);

            $this -> insertSkills($lessonId, $lesson -> getCoupleSkillsNote());
        }

        public function insertSkills(int $lessonId, array $skills): void
        {
            $stmt = $this -> db -> prepare('INSERT INTO constitutes (IDLesson, IDSkill, note) VALUES (?, ?, ?)');
            foreach ($skills as $skillNote) {
                $skillEnum = $skillNote['skill'];
                $note = $skillNote['note'];

                $idSkill = $this -> getSkillId($skillEnum);

                $stmt -> execute([
                                     $lessonId,
                                     $idSkill,
                                     $note -> value // Use value instead of name
                                 ]);
            }
        }

        public function getSkillId(Skills $skill): int
        {
            $stmt = $this -> db -> prepare('SELECT IDSkill FROM skills WHERE title = ?');
            $stmt -> execute([$skill -> value]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return (int)$row['IDSkill'];
            }
            else {
                $stmtInsert = $this -> db -> prepare('INSERT INTO skills (title, category) VALUES (?, ?)');
                $stmtInsert -> execute([$skill -> value, 'Default Category']);
                return (int)$this -> db -> lastInsertId();
            }
        }

        public function update(object $lesson): void
        {
            $stmt = $this -> db -> prepare(
                'UPDATE lessons SET start_date = ?, IDMonitor = ?, IDApprentice = ? WHERE IDLesson = ?');
            $stmt -> execute([
                                 $lesson -> getStartDate() -> format('Y-m-d H:i:s'),
                                 $lesson -> getIdMonitor(),
                                 $lesson -> getIdApprentice(),
                                 $lesson -> getId()
                             ]);

            $this -> deleteSkills($lesson -> getId());


            $this -> insertSkills($lesson -> getId(), $lesson -> getCoupleSkillsNote());
        }

        public function deleteSkills(int $lessonId): void
        {
            $stmt = $this -> db -> prepare('DELETE FROM constitutes WHERE IDLesson = ?');
            $stmt -> execute([$lessonId]);
        }

        public function delete(int $id): void
        {
            $this -> deleteSkills($id);
            $stmt = $this -> db -> prepare('DELETE FROM lessons WHERE IDLesson = ?');
            $stmt -> execute([$id]);
        }

        public function getAll(): array
        {
            $stmt = $this -> db -> query('SELECT * FROM lessons');
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $lessons = [];

            foreach ($rows as $row) {
                $lesson = new Lesson($row['IDMonitor'], $row['IDApprentice']);
                $lesson -> setStartDate(new DateTime($row['start_date']));
                $lesson -> setId($row['IDLesson']);
                $lesson -> setCoupleSkillsNote($this -> getSkills($row['IDLesson']));
                $lessons[] = $lesson;
            }
            return $lessons;
        }

        public function getSkills(int $lessonId): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM constitutes WHERE IDLesson = ?');
            $stmt -> execute([$lessonId]);
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            $skills = [];

            foreach ($rows as $row) {
                $idSkill = (int)$row['IDSkill'];
                $skillEnum = $this -> getSkillEnum($idSkill);
                if ($skillEnum !== null) {
                    $note = Qualification ::from($row['note']);
                    $skills[] = ['skill' => $skillEnum, 'note' => $note];
                }
                else {
                    // Handle the case where the skill ID does not correspond to any enum value
                    // Not implemeted yet
                }
            }

            return $skills;
        }

        public function getSkillEnum(int $idSkill): ?Skills
        {
            $stmt = $this -> db -> prepare('SELECT title FROM skills WHERE IDSkill = ?');
            $stmt -> execute([$idSkill]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $title = $row['title'];
                foreach (Skills ::cases() as $skillEnum) {
                    if ($skillEnum -> value === $title) {
                        return $skillEnum;
                    }
                }
            }

            return null;
        }

        public function read(int $id): ?Lesson
        {
            $stmt = $this -> db -> prepare('SELECT * FROM lessons WHERE IDLesson = ?');
            $stmt -> execute([$id]);
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $lesson = new Lesson($row['IDMonitor'], $row['IDApprentice']);
                $lesson -> setStartDate(new DateTime($row['start_date']));
                $lesson -> setId($row['IDLesson']);
                // Handle skills
                $lesson -> setCoupleSkillsNote($this -> getSkills($id));

                return $lesson;
            }

            return null;
        }

        public function getLessonsByUser(int $id): array
        {
            $stmt = $this -> db -> prepare('SELECT * FROM lessons WHERE IDMonitor = ? OR IDApprentice = ?');
            $stmt -> execute([$id, $id]);
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

            $lessons = [];
            foreach ($rows as $row) {
                $lesson = new Lesson($row['IDMonitor'], $row['IDApprentice']);
                $lesson -> setStartDate(new DateTime($row['start_date']));
                $lesson -> setId($row['IDLesson']);
                $lesson -> setCoupleSkillsNote($this -> getSkills($row['IDLesson']));

                $lessons[] = $lesson;
            }
            return $lessons;
        }

        public function getLastId(): int
        {
            $stmt = $this -> db -> query('SELECT IDLesson FROM lessons ORDER BY IDLesson DESC LIMIT 1');
            $row = $stmt -> fetch(PDO::FETCH_ASSOC);
            return $row['IDLesson'];
        }

    }