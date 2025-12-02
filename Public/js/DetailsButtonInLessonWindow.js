import {getTranslation} from "./translator/DynamicTranslator.js";

console.log("dtb script loaded");

document.getElementById('detailsButton').addEventListener('click', async function (e) {
    e.preventDefault();
    const select = document.getElementById('hiddenLessonId').value;

    if (!select || select === '0') {
        alert(await getTranslation("Please select a lesson"));
        e.preventDefault();
    } else {
        window.location.href = '/S3_B1_Papers-Please/index.php?action=apprentice-window&lessonId=' + select;
    }
});
