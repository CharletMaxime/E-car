console.log("cb script loaded");

const session = getSession();
document.querySelectorAll('.button-details-lesson').forEach(function (button) {
    button.addEventListener('click', function (e) {
        e.preventDefault();
        const lessonId = button.getAttribute('value');
        const urlParams = new URLSearchParams(lessonId);
        const date = urlParams.get('date');
        const time = urlParams.get('time');
        const monitorName = urlParams.get('monitorName');
        
        if (getSession().userData.grade !== 'APPRENTICE') {
            document.getElementById('apprenticeModalLesson').textContent = urlParams.get('apprenticeName');
            document.getElementById('deleteLesson').href += lessonId;
            document.getElementById('updateLesson').href += lessonId;
        }

        document.getElementById('detailsLesson').href += lessonId;
        document.getElementById('dateModalLesson').textContent = `${date} ${time}`;
        document.getElementById('MonitorModalLesson').textContent = monitorName;
    });
});

document.querySelectorAll('.button-height').forEach(button => {
    button.addEventListener('click', e => {
        const lessonId = button.getAttribute('value');
        const urlParams = new URLSearchParams(lessonId);
        const date = urlParams.get('date');
        const time = urlParams.get('time');
        const apprenticeId = urlParams.get('IDApprentice');
        const monitorName = urlParams.get('monitorName');

        if (session.userData.grade !== 'APPRENTICE') {
            const apprenticeOption = document.querySelector(`#apprentice option[value="${apprenticeId}"]`);
            document.getElementById('apprenticeModal').textContent = apprenticeOption ? apprenticeOption.textContent : 'Unknown';
            document.getElementById('deleteReservation').href += `${button.getAttribute('value')}`;
            document.getElementById('updateReservation').href += `${button.getAttribute('value')}`;
        }

        document.getElementById('dateModal').textContent = `${date} ${time}`;
        document.getElementById('monitorModal').textContent = monitorName;
    });
});



