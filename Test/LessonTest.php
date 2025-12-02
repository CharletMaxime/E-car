<?php

namespace Test;

require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
require_once ('../Model/Entities/FeedBack.php');
require_once ('../Model/Entities/User.php');
require_once ('../Model/Entities/Monitor.php');
require_once ('../Model/Entities/Apprentice.php');
require_once ('../Model/Entities/Lesson.php');
require_once ('../Model/Enum/Qualification.php');


use Model\Entities\Lesson;
use Model\Entities\FeedBack;
use PHPUnit\Framework\TestCase;
use DateTime;
use Model\Enum\Qualification;

class LessonTest extends TestCase
{
    private Lesson $lesson;
    private FeedBack $feedback;

    // Initialisation de Lesson avant chaque test
    protected function setUp(): void
    {
        // Crée une instance de FeedBack pour le test
        $this->feedback = new FeedBack();
        $this->feedback->setIdAuthor(1);
        $this->feedback->setContent("Très bonne leçon.");
        $this->feedback->setDateCreation(new DateTime("2024-11-01"));
        $this->feedback->setDateLastModification(new DateTime("2024-11-02"));
        $this->feedback->setIdLesson(1001);

        // Crée une instance de Lesson avec des IDs fictifs
        $this->lesson = new Lesson(1, 2);
        $this->lesson->setStartDate(new DateTime("2024-11-01 10:00:00"));
        $this->lesson->setCoupleSkillsNote([
            ['skill' => 'Conduite', 'note' => Qualification::PERFECTLY_ACQUIRED],
            ['skill' => 'Politesse', 'note' => Qualification::ACQUIRED],
        ]);
    }

    // Test des setters et getters pour la date de début de la leçon
    public function testSetGetStartDate()
    {
        $date = new DateTime("2024-11-02 14:00:00");
        $this->lesson->setStartDate($date);
        $this->assertEquals($date, $this->lesson->getStartDate());
    }

    // Test des setters et getters pour l'ID du monitor
    public function testGetIdMonitor()
    {
        $this->assertEquals(1, $this->lesson->getIdMonitor());
    }

    // Test des setters et getters pour l'ID de l'apprenti
    public function testGetIdApprentice()
    {
        $this->assertEquals(2, $this->lesson->getIdApprentice());
    }

    // Test des setters et getters pour les compétences et leurs notes
    public function testSetGetCoupleSkillsNote()
    {
        $skills = [
            ['skill' => 'Conduite', 'note' => Qualification::NOT_ACQUIRED],
            ['skill' => 'Créneau', 'note' => Qualification::ALMOST_ACQUIRED],
        ];
        $this->lesson->setCoupleSkillsNote($skills);
        $this->assertEquals($skills, $this->lesson->getCoupleSkillsNote());
    }

    // Test des valeurs de l'énumération Qualification
    public function testQualificationEnumValues()
    {
        // Test si les valeurs de l'énumération sont correctes
        $this->assertEquals('Non évalué', Qualification::NOT_EVALUATED->value);
        $this->assertEquals('Non acquis', Qualification::NOT_ACQUIRED->value);
        $this->assertEquals('Partiellement acquis', Qualification::PARTIALLY_ACQUIRED->value);
        $this->assertEquals('Presque acquis', Qualification::ALMOST_ACQUIRED->value);
        $this->assertEquals('Acquis', Qualification::ACQUIRED->value);
        $this->assertEquals('Parfaitement acquis', Qualification::PERFECTLY_ACQUIRED->value);
    }
}
