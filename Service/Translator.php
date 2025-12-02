<?php

/**
 * @package Service
 */
namespace Service;

use Exception;
use Service\Interfaces\ITranslator;

/**
 * Basic translator service that implements ITranslator interface
 * Returns the translation for a given key depending on the user's language preference
 * Uses JSON dictionary files instead of PHP files
 */
class Translator implements ITranslator
{
    /**
     * Translates a given key into the corresponding text based on the user's language preference.
     *
     * This instance method handles translations by:
     * 1. Getting the user's language preference from cookies (defaults to French)
     * 2. Loading the appropriate JSON language dictionary file
     * 3. Returning the translated text for the given key
     *
     * @param string $key The translation key to look up in the language dictionary
     * @return string The translated text corresponding to the key in the selected language
     * @throws Exception If the dictionary file is not found
     * @throws Exception If the key doesn't exist in the dictionary
     * @throws Exception If the JSON file is invalid
     *
     * @example
     * // Assuming 'welcome' is a key in the dictionary
     * $translator = new Translation();
     * $translated = $translator->translate('welcome');
     * // Returns "Bienvenue" if language is 'fr'
     * // Returns "Welcome" if language is 'en'
     *
     * File Structure:
     * /View
     *   /Dictionaries
     *     fr.json
     *     en.json
     *
     * Dictionary File Format (e.g., fr.json):
     * {
     *     "welcome": "Bienvenue",
     *     "goodbye": "Au revoir"
     * }
     *
     * Usage Notes:
     * - Language preference is stored in a cookie named 'language'
     * - Default language is French ('fr') if no cookie is set
     * - Dictionary files should be valid JSON files
     * - Dictionary files should be located in the Public/Dictionaries directory
     * - Keys should be consistent across all language dictionary files
     *
     * Best Practices:
     * - Use consistent key naming conventions (e.g., lowercase with underscores)
     * - Always provide translations for all keys in all language files
     * - Consider implementing fallback mechanisms for missing translations
     * - Validate JSON file structure and content
     * - Consider caching dictionary content for better performance
     */
    public function translate(string $key): string
    {
        $language = $_COOKIE['language'] ?? 'fr';
        $dictionaryPath = __DIR__ . '/../Public/Dictionaries/' . $language . '.json';

        if (!file_exists($dictionaryPath)) {
            throw new Exception("Dictionary file not found for language: $language");
        }

        $jsonContent = file_get_contents($dictionaryPath);
        if ($jsonContent === false) {
            throw new Exception("Unable to read dictionary file for language: $language");
        }

        $translations = json_decode($jsonContent, true);
        if ($translations === null) {
            throw new Exception("Invalid JSON in dictionary file for language: $language. Error: " . json_last_error_msg());
        }

        if (!isset($translations[$key])) {
            throw new Exception("Translation key not found: $key");
        }

        return $translations[$key];
    }
}