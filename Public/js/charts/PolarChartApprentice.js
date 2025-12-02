console.log("polarChart loaded");

const lessons = getLessons();
const students = getStudents();

function convertNoteToValue(note) {
    const mapping = {
        'Non acquis': 0, 'Partiellement acquis': 1, 'Presque acquis': 2, 'Acquis': 3, 'Parfaitement acquis': 4
    };
    return mapping[note] !== undefined ? mapping[note] : null;
}

function calculateSkillAverages(studentId) {
    const studentLessons = lessons.filter(lesson => lesson.idApprentice === studentId);
    const competences = ["Savoir s’installer et assurer la sécurité à bord", "Effectuer les vérifications du véhicule", "Connaitre et utiliser les commandes", "Prendre l’information", "Adapter son allure aux circonstances", "Appliquer la réglementation", "Communiquer avec les autres usagers", "Partager la chaussée", "Maintenir des espaces de sécurité"];

    return competences.map(competence => {
        let total = 0;
        let count = 0;
        studentLessons.forEach(lesson => {
            const skillNote = lesson.coupleSkillsNote.find(skill => skill.skill === competence);
            if (skillNote) {
                const value = convertNoteToValue(skillNote.note);
                if (value !== null) {
                    total += value;
                    count++;
                }
            }
        });
        return count > 0 ? parseFloat((total / count).toFixed(2)) : 0;
    });
}

function createPolarChart(studentId, elementId) {
    const competences = ["C1", "C2", "C3", "C4", "C5", "C6", "C7", "C8", "C9"];

    const averages = calculateSkillAverages(studentId);

    const options = {
        series: averages, chart: {
            height: 400, type: 'polarArea'
        }, labels: competences, fill: {
            opacity: 0.8
        }, stroke: {
            colors: ['#fff']
        }, colors: [// Couleurs par groupe
            '#0096b4', '#0074f2', '#5e00e5', // Bleu pour le groupe 1
            '#8bb922', '#00bb59', '#c8dc00', // Vert pour le groupe 2
            '#dc3200', '#dc6e00', '#eadf00'  // Rouge pour le groupe 3
        ], legend: {
            position: 'left'
        }, responsive: [{
            breakpoint: 480, options: {
                chart: {
                    height: 300
                }, legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    const chart = new ApexCharts(document.querySelector(`#${elementId}`), options);
    chart.render();
}

const urlParams = new URLSearchParams(window.location.search);
const action = urlParams.get('action');

if (getSession().userData.grade === 'APPRENTICE') {
    createPolarChart(getSession().userData.IDUser, "chartHome");
} else {
    const currentMonitorId = getSession().userData.IDUser;
    const studentsWithLessons = students.filter(student => lessons.some(lesson => lesson.idMonitor === currentMonitorId && lesson.idApprentice === student.id));

    studentsWithLessons.forEach((student, index) => {
        createPolarChart(student.id, `radarChart${index + 1}`);
    });
}