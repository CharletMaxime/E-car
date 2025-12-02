console.log("mas script loaded");

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const IDApprentice = urlParams.get('IDApprentice');

    if (IDApprentice) {
        const selectElement = document.getElementById('eleve');
        if (selectElement) {
            for (let option of selectElement.options) {
                if (option.value === IDApprentice) {
                    option.selected = true;
                    break;
                }
            }
        }
    }
});
