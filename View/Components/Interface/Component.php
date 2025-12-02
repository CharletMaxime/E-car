<?php

namespace Components\Interface;

use Injector\Injector;
use Service\Interfaces\ITranslator;

/**
 * Abstract Component Class
 *
 * Base abstract class that provides the foundation for all components in the system.
 * Components are reusable UI elements that can be rendered and have access to translation capabilities.
 *
 * This class enforces a consistent structure for all components by requiring them to implement
 * a render method while providing automatic translation service injection through the constructor.
 *
 * @package Components\Interface
 *
 * @example
 * class MyComponent extends Component {
 *     public function render(): string {
 *         return '<div>My Component Content</div>';
 *     }
 * }
 *
 * @abstract
 */
abstract class Component
{
    protected ITranslator $translator;

    /**
     * Renders the component and returns its output.
     *
     * This method must be implemented by all concrete component classes.
     * It should return the fully rendered HTML/output of the component.
     *
     * @return string The complete rendered output of the component
     *
     * @throws \RuntimeException If the rendering process fails
     *
     * @example
     * public function render(): string {
     *     return '<div class="my-component">' . $this->content . '</div>';
     * }
     */
    abstract public function render(): string;

    /**
     * Constructor for the Component class.
     *
     * Initializes a new component instance and automatically injects the translator service
     * using the Injector singleton. This ensures all components have access to translation
     * capabilities without explicit dependency injection.
     *
     * @throws \RuntimeException If the translator service cannot be retrieved
     */
    public function __construct()
    {
        $this -> translator = Injector::getInstance()->getTranslator();
    }
}