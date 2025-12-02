import {getTranslation} from '/S3_B1_Papers-Please/public/js/translator/DynamicTranslator.js';

console.log("lb script loaded");

handleButtonClick('detailsButton', 'apprentice-window');
if (getSession().userData.grade === 'MONITOR' || getSession().userData.grade === 'ADMIN') {
    handleButtonClick('deleteButton', 'delete-lesson');
    handleButtonClick('updateButton', 'lesson-window');
}

function handleButtonClick(buttonId, action) {
    document.getElementById('lessonSelect').addEventListener('change', function () {
        document.getElementById(buttonId).href = `/S3_B1_Papers-Please/index.php?action=${action}&lessonId=${this.value}`;
    });

    document.getElementById(buttonId).addEventListener('click', async e => {
        const select = document.getElementById('lessonSelect');
        const selectedLesson = select.value;

        if (buttonId === 'deleteButton') {
            document.getElementById('delete-button-modal').href += selectedLesson;
        }

        if (!selectedLesson) {
            alert(await getTranslation("Please select a lesson"));
            e.preventDefault();
        }
    });
}

