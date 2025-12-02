import {getTranslation} from '/S3_B1_Papers-Please/public/js/translator/DynamicTranslator.js';

console.log("barChart loaded");

const lessons = getLessons();
const students = getStudents();

const skills = lessons[0].coupleSkillsNote.map(item => item.skill);

async function applyTranslations(array) {
    const results = [];
    for (const element of array) {
        const translation = await getTranslation(element);
        results.push(translation);
    }
    return results;
}

async function initializeChart() {
    // Obtenir les traductions
    const translatedSkills = await applyTranslations(skills);
    console.log("Translations:", translatedSkills);

    function convertNoteToNumber(note) {
        switch (note) {
            case "Non évalué":
                return 0;
            case "Non acquis":
                return 1;
            case "Partiellement acquis":
                return 3;
            case "Presque acquis":
                return 5;
            case "Acquis":
                return 8;
            case "Parfaitement acquis":
                return 10;
            default:
                return 0;
        }
    }

    const studentNames = students.map(student => ({
        fullName: `${student.firstName} ${student.lastName}`,
        id: student.id
    }));

    const studentsWithNotes = students.map(student => {
        const studentLessons = lessons.filter(lesson => lesson.idApprentice === student.id);

        const allNotes = studentLessons.flatMap(lesson =>
            lesson.coupleSkillsNote.map(csn => ({
                skill: csn.skill,
                note: csn.note
            }))
        );

        const skillStats = {};
        for (const n of allNotes) {
            const numericNote = convertNoteToNumber(n.note);
            if (!skillStats[n.skill]) {
                skillStats[n.skill] = {sum: 0, count: 0};
            }
            skillStats[n.skill].sum += numericNote;
            skillStats[n.skill].count += 1;
        }

        const skillNoteMap = {};
        for (const skill in skillStats) {
            const {sum, count} = skillStats[skill];
            skillNoteMap[skill] = sum / count;
        }

        return {
            fullName: `${student.firstName} ${student.lastName}`,
            id: student.id,
            notesBySkill: skillNoteMap
        };
    });

    const series = studentsWithNotes.map(student => ({
        name: student.fullName,
        data: skills.map(skillName =>
            Math.round((student.notesBySkill[skillName] || 0) * 10) / 10
        )
    }));

    const options = {
        series: series,
        chart: {
            type: 'bar',
            height: '200%',
            width: '90%',
        },
        plotOptions: {
            bar: {
                horizontal: true,
                dataLabels: {
                    position: 'top',
                }
            }
        },
        dataLabels: {
            enabled: true,
            offsetX: -20,
            style: {
                fontSize: '13px',
                colors: ['#fff']
            }
        },
        stroke: {
            show: true,
            width: 1,
            colors: ['#fff']
        },
        tooltip: {
            shared: true,
            intersect: false
        },
        xaxis: {
            categories: translatedSkills,
        },
    };

    // Rendu du graphique
    const chart = new ApexCharts(document.querySelector("#barChart"), options);
    chart.render();
}

initializeChart().catch(error => {
    console.error("Error initializing chart:", error);
});