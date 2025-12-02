<?php

namespace Config;

use Exception;

/**
 * Class Config
 *
 * This class handles the configuration parameters for the application.
 * It loads parameters from configuration files and provides methods to retrieve them.
 */
class Config
{
    /**
     * @var array|null $param Stores the configuration parameters.
     */
    private static $param;

    /**
     * Return a value of a configuration parameter.
     *
     * @param string $name The name of the configuration parameter.
     * @param mixed|null $defaultValue The default value to return if the parameter is not found.
     * @return mixed|null The value of the configuration parameter or the default value.
     * @throws Exception If no configuration files are found.
     */
    public static function get($name, $defaultValue = null)
    {
        if (isset(self ::getParameter()[$name])) {
            $value = self ::getParameter()[$name];
        } else {
            $value = $defaultValue;
        }
        return $value;
    }

    /**
     * Return an array of parameters and load it if needed.
     *
     * @return array|false The array of configuration parameters or false if loading fails.
     * @throws Exception If no configuration files are found.
     */
    private static function getParameter(): false|array
    {
        if (self ::$param == null) {
            $filePath = "Config/prod.ini";
            if (!file_exists($filePath)) {
                $filePath = "Config/dev.ini";
            }
            if (!file_exists($filePath)) {
                throw new Exception("No configuration files found");
            } else {
                self ::$param = parse_ini_file($filePath);
            }
        }
        return self ::$param;
    }
}