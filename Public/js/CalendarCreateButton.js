import {getTranslation} from "./translator/DynamicTranslator.js";

console.log("ccb script loaded");

document.querySelectorAll('.button-create').forEach(function (button) {
    button.addEventListener('click', async function (e) {
        e.preventDefault();
        const dateValue = button.getAttribute('value');
        const urlParams = new URLSearchParams(dateValue);
        document.getElementById('datetime').value = `${urlParams.get('date')}T${urlParams.get('time').replace('%3A', ':')}`;
        const dateTime = new Date(document.getElementById('datetime').value);
        const now = new Date();

        if (dateTime < now) {
            document.querySelector('.changing-name').textContent = await getTranslation("Create a lesson");
        } else {
            document.querySelector('.changing-name').textContent = await getTranslation("Create a reservation");
        }
    });
});