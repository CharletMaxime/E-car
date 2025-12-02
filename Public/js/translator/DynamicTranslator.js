/**
 * Translation service using a procedural approach
 * Translations are stored in JSON files per language
 */

// Global variables for the translation system
const DICTIONARY_PATH = '/S3_B1_Papers-Please/Public/Dictionaries';
const DEFAULT_LANGUAGE = 'fr';
let currentLanguage = null;
let translations = null;

/**
 * Gets the current language from cookies
 * @returns {string} Language code (e.g., 'fr', 'en')
 */
async function getLanguageFromCookies() {
    let language = DEFAULT_LANGUAGE;
    const cookies = document.cookie.split(';');

    for (let i = 0; i < cookies.length; i++) {
        const parts = cookies[i].trim().split('=');
        if (parts[0] === 'language') {
            language = parts[1];
            break;
        }
    }

    return language;
}

/**
 * Sets the current working language
 * @param {string} language - Language code to set
 */
async function setLanguage(language) {
    currentLanguage = language;
    translations = null;  // Reset translations when language changes
}

/**
 * Loads translations from a JSON file
 * @param {string} language - Language code
 * @returns {Promise<void>}
 */
async function loadTranslations(language) {
    try {
        const lang = await language
        const response = await fetch(`${DICTIONARY_PATH}/${lang}.json`);
        if (!response.ok) {
            throw new Error(`Translation file not found for language: ${language}`);
        }
        translations = await response.json();
        currentLanguage = language;
    } catch (error) {
        console.error(`Failed to load translations: ${error.message}`);
        translations = {};
    }
}

/**
 * Gets a translation for a key
 * @param {string} key - Translation key to look up
 * @returns {Promise<string>} Translated text or the key if translation fails
 *
 * @example
 * // Basic usage
 * const text = await getTranslation('welcome');
 * console.log(text); // Prints "Bienvenue" or "Welcome" depending on language
 */
export async function getTranslation(key) {
    // Initialize or update language if needed
    if (currentLanguage === null) {
        currentLanguage = getLanguageFromCookies();
    }

    // Load translations if not loaded
    if (translations === null) {
        await loadTranslations(currentLanguage);
    }

    // Return translation or key if not found
    return translations[key] || key;
}

/**
 * Resets the translation system
 */
async function resetTranslations() {
    currentLanguage = null;
    translations = null;
}

// Initialize the system when the script loads
setLanguage(getLanguageFromCookies());
//console.log(currentLanguage)