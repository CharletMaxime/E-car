<?php

namespace Controller\Router\Route;


use Controller\LegalController;
use Controller\Router\Route;

/**
 *
 * @author Maxime CHARLET
 */
class RouteCGU extends Route
{

    private LegalController $controller;

    public function __construct(LegalController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    /**
     * @inheritDoc
     */
    public function getRoute(array $params): void
    {
        $this->controller->termsOfUse();
    }

    /**
     * @inheritDoc
     */
    public function postRoute(array $params): void
    {
        $this->controller->termsOfUse();
    }
}