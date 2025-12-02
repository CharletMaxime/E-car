function changeLanguage(lang) {
    // Calculate the expiration date for 1 month from now
    const date = new Date();
    date.setMonth(date.getMonth() + 1); // Add 1 month to the current date

    // Set the 'language' cookie with the calculated expiration date
    document.cookie = "language=" + encodeURIComponent(lang) +
        "; path=/" +  // Make the cookie available across the entire site
        "; expires=" + date.toUTCString(); // Set the expiration date in UTC format
    
    location.reload();
    /*
    // Close the Bootstrap modal
    var languageModal = new bootstrap.Modal(document.getElementById('languageModal'));
    languageModal.hide();
     */
}
