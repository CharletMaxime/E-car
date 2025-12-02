<?php

namespace Test;

require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
require_once ('../Model/Entities/FeedBack.php');
require_once ('../Model/Entities/User.php');
require_once ('../Model/Entities/Monitor.php');
require_once ('../Model/Entities/Apprentice.php');

use DateTime;
use Model\Entities\User;
use Model\Entities\FeedBack;
use PHPUnit\Framework\TestCase;

class FeedBackTest extends TestCase
{
    private FeedBack $feedback;

    // Initialisation de FeedBack avant chaque test
    protected function setUp(): void
    {
        // Crée une instance de FeedBack avec de fausses données
        $this->feedback = new FeedBack();
        $this->feedback->setIdAuthor(1);
        $this->feedback->setContent("Excellent cours !");
        $this->feedback->setDateCreation(new DateTime("2024-11-01"));
        $this->feedback->setDateLastModification(new DateTime("2024-11-02"));
        $this->feedback->setIdLesson(101);
    }

    // Test des setters et getters pour l'ID du monitor (author)
    public function testSetGetIdAuthor()
    {
        $this->feedback->setIdAuthor(2);
        $this->assertEquals(2, $this->feedback->getIdAuthor());
    }

    // Test des setters et getters pour le contenu du feedback
    public function testSetGetContent()
    {
        $this->feedback->setContent("Super cours !");
        $this->assertEquals("Super cours !", $this->feedback->getContent());
    }

    // Test des setters et getters pour la date de création
    public function testSetGetDateCreation()
    {
        $date = new DateTime("2024-11-03");
        $this->feedback->setDateCreation($date);
        $this->assertEquals($date, $this->feedback->getDateCreation());
    }

    // Test des setters et getters pour la dernière modification
    public function testSetGetDateLastModification()
    {
        $date = new DateTime("2024-11-04");
        $this->feedback->setDateLastModification($date);
        $this->assertEquals($date, $this->feedback->getDateLastModification());
    }

    // Test des setters et getters pour l'ID de la leçon associée
    public function testSetGetIdLesson()
    {
        $this->feedback->setIdLesson(102);
        $this->assertEquals(102, $this->feedback->getIdLesson());
    }
}
