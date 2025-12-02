<?php

namespace Controller;

use League\Plates\Engine;

/**
 * Return the current error in the template of error's page by the response code
 * HTTP response code @link https://developer.mozilla.org/en-US/docs/Web/HTTP/Status#client_error_responses
 * @author Maxime CHARLET
 */
class ErrorController
{

    private Engine $template;

    /**
     * Constructor with a different template for errors HTTP
     */
    public function __construct()
    {
        $this->template = new Engine('View/ErrorView');
    }

    /**
     * Return the view of error 400
     * @template PLATES
     * @method void render() [<parameters> string $nameOfView, array $varsOfView
     * @note Bad Request
     * @return void
     * @author Maxime CHARLET
     */
    public function displayErrorPage400(): void
    {
        echo $this->template->render('ErrorPageTemplate',
            [
                'h1' => 'Error 400: Bad Request',
                'title' => 'Bad Request',
            ]);
    }

    /**
     * Return the view of error 404
     * @note Page not found
     * @example Error 404 because of security, the page isn't shown to the user who test the access to the page
     * @template PLATES
     * @method void render() <parameters> string $nameOfView, array $varsOfView
     * @return void
     * @author Maxime CHARLET
     */
    public function displayErrorPage404(): void
    {
        echo $this->template->render('ErrorPageTemplate',
            [
                'h1' => 'Error 404: Page not found',
                'title' => 'Page not found',
            ]);
    }

    /**
     * Return the view of error 401 view
     * @note Unauthorized ('Unauthenticated' error)
     * @method void render() [<parameters> string $nameOfView, array $varsOfView]
     * @template PLATES
     * @return void
     * @author Maxime CHARLET
     */
    public function displayErrorPage401(): void
    {
        echo $this->template->render('ErrorPageTemplate',
            [
                'h1' => 'Error 401: Unauthorized',
                'title' => 'Unauthorized',
            ]);
    }

    /**
     * Return the view of error 403
     * @note Forbidden Error
     * @template PLATES
     * @return void
     * @author Maxime CHARLET
     * @method void render() [<parameters> string $nameOfView, array $varsOfView]
     */
    public function displayErrorPage403(): void
    {
        echo $this->template->render('ErrorPageTemplate',
            [
                'h1' => 'Error 403: Forbidden',
                'title' => 'Forbidden',
            ]);
    }

    /**
     * Return the view of error 503
     * @note Service unavailable
     * @template PLATES
     * @return void
     * @author Maxime CHARLET
     * @method void render() <parameters>[string $nameOfView, array $varsOfView]
     */
    public function displayErrorPage503(): void
    {
        echo $this->template->render('ErrorPageTemplate',
            [
                'h1' => 'Error 503: Service Unavailable',
                'title' => 'Service unavailable',
            ]);
    }

    /**
     * Return the view of error 500
     * @template PLATES
     * @note Internal server error
     * @return void
     * @method void render() <parameters> [string $nameOfView, array $varsOfView]
     * @author Maxime CHARLET
     */
    public function displayErrorPage500(): void
    {
        echo $this->template->render('ErrorPageTemplate',
            [
                'h1' => 'Error 500: Internal Server Error',
                'title' => 'Internal Server Error',
            ]);
    }
}