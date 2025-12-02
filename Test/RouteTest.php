<?php

namespace Test;

require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
require_once('../Controller/Router/Route.php');
require_once('../Controller/Router/Router.php');
require_once('../Vendor/Plates/src/Engine.php');
require_once('../Vendor/Plates/src/Template/Directory.php');

use Controller\Router\Route;
use Controller\Router\Router;
use Exception;
use PHPUnit\Framework\TestCase;

class RouteTest extends TestCase
{
    private $router;

    public function __construct(string $name)
    {
        parent::__construct($name);
    }

    public function testHomeRoute()
    {
        $get = ['action' => 'home'];
        $this->router->routing($get, []);
        $this->assertEquals('home', $this->router->getActionKey());
    }

    public function testAddLessonRoute()
    {
        $get = ['action' => 'add-lesson'];
        $this->router->routing($get, []);
        $this->assertEquals('add-lesson', $this->router->getActionKey());
    }

    public function testLessonWindowRoute()
    {
        $get = ['action' => 'lesson-window'];
        $this->router->routing($get, []);
        $this->assertEquals('lesson-window', $this->router->getActionKey());
    }

    public function testApprenticeWindowRoute()
    {
        $get = ['action' => 'apprentice-window'];
        $this->router->routing($get, []);
        $this->assertEquals('apprentice-window', $this->router->getActionKey());
    }

    public function testDeleteLessonRoute()
    {
        $get = ['action' => 'delete-lesson'];
        $this->router->routing($get, []);
        $this->assertEquals('delete-lesson', $this->router->getActionKey());
    }

    public function testDeleteReservationRoute()
    {
        $get = ['action' => 'delete-reservation'];
        $this->router->routing($get, []);
        $this->assertEquals('delete-reservation', $this->router->getActionKey());
    }

    public function testUpdateReservationRoute()
    {
        $get = ['action' => 'update-reservation'];
        $this->router->routing($get, []);
        $this->assertEquals('update-reservation', $this->router->getActionKey());
    }

    public function testAddReservationRoute()
    {
        $get = ['action' => 'add-reservation'];
        $this->router->routing($get, []);
        $this->assertEquals('add-reservation', $this->router->getActionKey());
    }

    protected function setUp(): void
    {
        // Create an anonymous class that extends Route to test the abstract methods
        $this->route = new class extends Route {
            public function getRoute(array $params): void
            {
            }

            public function postRoute(array $params): void
            {
            }

            public function getParam(array $params, string $key, bool $required = true)
            {
                if (!isset($params[$key])) {
                    throw new Exception("Parameter '$key' missing");
                }
                if ($required && empty($params[$key])) {
                    throw new Exception("Parameter '$key' empty");
                }
                return $params[$key];
            }
        };

        $this->router = new Router();
    }
}