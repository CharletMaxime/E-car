<?php

namespace Controller\Router\Route;

use Controller\ErrorController;
use Controller\Router\Route;

/**
 * Redirect a page thanks to the <parameter> 'responseCode'
 * @author Maxime CHARLET
 */
class RouteError extends Route
{

    private ErrorController $errorController;

    public function __construct(ErrorController $errorController)
    {
        parent::__construct();
        $this->errorController = $errorController;
    }

    public function getRoute(array $params): void
    {
        switch ($params["responseCode"]) {
            case '400':
                $this->errorController->displayErrorPage400();
                break;
            case '401':
                $this->errorController->displayErrorPage401();
                break;
            case '403':
                $this->errorController->displayErrorPage403();
                break;
            case '500':
                $this->errorController->displayErrorPage500();
                break;
            case '503':
                $this->errorController->displayErrorPage503();
                break;
            default:
                $this->errorController->displayErrorPage404();
                break;
        }
    }

    public function postRoute(array $params): void
    {
        switch ($params["responseCode"]) {
            case '400':
                $this->errorController->displayErrorPage400();
                break;
            case '401':
                $this->errorController->displayErrorPage401();
                break;
            case '403':
                $this->errorController->displayErrorPage403();
                break;
            case '500':
                $this->errorController->displayErrorPage500();
                break;
            case '503':
                $this->errorController->displayErrorPage503();
                break;
            default:
                $this->errorController->displayErrorPage404();
                break;
        }
    }
}