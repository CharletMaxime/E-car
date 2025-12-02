document.addEventListener("DOMContentLoaded", function () {
    const lessons = getLessons();
    const session = getSession();
    const userGrade = session.userData.grade;
    const userId = session.userData.IDUser;

    function convertNoteToValue(note) {
        const mapping = {
            'Non acquis': 0,
            'Partiellement acquis': 1,
            'Presque acquis': 2,
            'Acquis': 3,
            'Parfaitement acquis': 4
        };
        return mapping[note] !== undefined ? mapping[note] : null;
    }

    function calculateStatistics(studentId) {
        const studentLessons = lessons.filter(lesson => lesson.idApprentice === studentId);

        if (studentLessons.length === 0) {
            return {
                bestSkill: null,
                worstSkill: null,
                bestSkillAvg: null,
                worstSkillAvg: null,
                lastLessonStrength: "Aucune leçon disponible",
                lastLessonWeakness: "Aucune leçon disponible",
                lessonCount: 0,
                lessonHours: 0
            };
        }

        const competences = [
            "Savoir s’installer et assurer la sécurité à bord",
            "Effectuer les vérifications du véhicule",
            "Connaitre et utiliser les commandes",
            "Prendre l’information",
            "Adapter son allure aux circonstances",
            "Appliquer la réglementation",
            "Communiquer avec les autres usagers",
            "Partager la chaussée",
            "Maintenir des espaces de sécurité"
        ];

        const skillAverages = competences.map(skill => {
            let total = 0;
            let count = 0;

            studentLessons.forEach(lesson => {
                const skillNote = lesson.coupleSkillsNote.find(skillItem => skillItem.skill === skill);
                if (skillNote) {
                    const value = convertNoteToValue(skillNote.note);
                    if (value !== null) {
                        total += value;
                        count++;
                    }
                }
            });

            return {
                skill,
                average: count > 0 ? (total / count).toFixed(2) : 0
            };
        });

        const bestSkill = skillAverages.reduce((prev, current) =>
            current.average > prev.average ? current : prev
        );
        const worstSkill = skillAverages.reduce((prev, current) =>
            current.average < prev.average ? current : prev
        );

        const lastLesson = studentLessons[studentLessons.length - 1];

        return {
            bestSkill: bestSkill.skill,
            worstSkill: worstSkill.skill,
            bestSkillAvg: bestSkill.average,
            worstSkillAvg: worstSkill.average,
            lastLessonStrength: lastLesson.coupleSkillsNote.find(skill => skill.note === "Parfaitement acquis")?.skill || "Aucun point fort",
            lastLessonWeakness: lastLesson.coupleSkillsNote.find(skill => skill.note === "Non acquis")?.skill || "Aucun point faible",
            lessonCount: studentLessons.length,
            lessonHours: studentLessons.length // 1 heure par leçon
        };
    }

    function updateList(studentId, elementId) {
        const stats = calculateStatistics(studentId);

        const listElement = document.querySelector(`#${elementId}`);
        listElement.innerHTML = `
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Compétence la mieux réussie : ${stats.bestSkill} (moyenne : ${stats.bestSkillAvg})</li>
                <li class="list-group-item">Compétence la moins réussie : ${stats.worstSkill} (moyenne : ${stats.worstSkillAvg})</li>
                <li class="list-group-item">Nombre total de leçons : ${stats.lessonCount}</li>
            </ul>
        `;
    }

    if (userGrade === 'MONITOR') {
        const currentMonitorId = userId;
        const studentIds = lessons
            .filter(lesson => lesson.idMonitor === currentMonitorId)
            .map(lesson => lesson.idApprentice)
            .filter((value, index, self) => self.indexOf(value) === index); // Éliminer les doublons

        studentIds.forEach((studentId, index) => {
            updateList(studentId, `genericMonitor-chart-${index + 1}`);
        });
    } else if (userGrade === 'APPRENTICE') {
        updateList(userId, "genericApprentice-chart-1");
    }
});
