<?php

namespace Controller\Router\Route;


use Controller\LegalController;
use Controller\Router\Route;

/**
 *
 * @author Maxime CHARLET
 */
class RouteLegalMentions extends Route
{

    private LegalController $legalController;

    public function __construct(LegalController $legalController)
    {
        parent::__construct();
        $this->legalController = $legalController;
    }

    /**
     * @inheritDoc
     */
    public function getRoute(array $params): void
    {
        $this->legalController->legalMentions();
    }

    /**
     * @inheritDoc
     */
    public function postRoute(array $params): void
    {
        $this->legalController->legalMentions();
    }
}