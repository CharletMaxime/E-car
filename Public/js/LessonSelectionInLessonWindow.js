console.log("lsilw script loaded");

document.addEventListener("DOMContentLoaded", function () {
    const lessonSelect = document.getElementById("lessonSelect");
    const urlParams = new URLSearchParams(window.location.search);
    const lessonId = urlParams.get("lessonId");

    if (lessonId) {
        lessonSelect.value = lessonId;
        document.getElementById('hiddenLessonId').value = lessonId;
    } else {
        document.getElementById('save-button').setAttribute('disabled', 'disabled');
    }
});

document.getElementById('lessonSelect').addEventListener('change', function () {
    document.getElementById('hiddenLessonId').value = this.value;

    if (this.value !== '0') {
        window.location.href = '/S3_B1_Papers-Please/index.php?action=lesson-window&lessonId=' + this.value;
    } else {
        document.getElementById('save-button').setAttribute('disabled', 'disabled');
    }
});