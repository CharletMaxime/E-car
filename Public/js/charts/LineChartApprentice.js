import {getTranslation} from '/S3_B1_Papers-Please/public/js/translator/DynamicTranslator.js';

console.log("lineChart loaded");

const lessons = getLessons();
const studentId = getSession().userData.IDUser;
const studentLessons = lessons.filter(lesson => lesson.idApprentice === studentId);

function convertNoteToValue(note) {
    const mapping = {
        'Non acquis': 0, 'Partiellement acquis': 1, 'Presque acquis': 2, 'Acquis': 3, 'Parfaitement acquis': 4
    };
    return mapping[note] !== undefined ? mapping[note] : null;
}

const c1 = [await getTranslation("c1"), await getTranslation("c2"), await getTranslation("c3")];
const c2 = [await getTranslation("c4"), await getTranslation("c5"), await getTranslation("c6")];
const c3 = [await getTranslation("c7"), await getTranslation("c8"), await getTranslation("c9")];

function generateSeriesForGroup(competences) {
    return competences.map(competence => {
        return {
            name: competence, data: studentLessons.map(lesson => {
                const skillNote = lesson.coupleSkillsNote.find(skill => skill.skill === competence);
                const noteValue = skillNote ? convertNoteToValue(skillNote.note) : null;
                return noteValue;
            })
        };
    });
}

const categories = studentLessons.map(lesson => {
    const date = new Date(lesson.start_date.date);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric', month: 'long', day: 'numeric'
    });
});

async function createChartOptions(series, gradientColors) {
    const test = {
        series: series, chart: {
            height: 450, type: 'line', zoom: {
                enabled: false
            }
        }, colors: gradientColors, stroke: {
            curve: 'smooth', width: 5
        }, xaxis: {
            categories: categories, title: {
                text: await getTranslation("Lessons")
            }
        }, yaxis: {
            title: {
                text: await getTranslation("Skill Level")
            }, min: 0, max: 4, tickAmount: 4, labels: {
                formatter: async function (value) {
                    const labels = [await getTranslation("Not acquired"), await getTranslation("Partially acquired"), await getTranslation("Almost acquired"), await getTranslation("Acquired"), await getTranslation("Perfectly acquired")];
                    return labels[value];
                }
            }
        }, legend: {
            position: 'bottom', horizontalAlign: 'center', floating: false, offsetY: 0, offsetX: 0
        }
    };
    console.log(test);
    return test;
}

const blueGradient = ['rgba(100, 5, 240, 1)', 'rgba(0, 123, 255, 1)', 'rgba(0, 150, 180, 1)'];
const greenGradient = ['rgba(0, 190, 90, 1)', 'rgba(140, 186, 35, 1)', 'rgba(200, 220, 0, 1)'];
const redGradient = ['rgba(242, 230, 0 , 1)', 'rgba(220, 110, 0, 1)', 'rgba(220, 50, 0, 1)'];

async function renderCharts() {
    const chart1Options = await createChartOptions(generateSeriesForGroup(c1), blueGradient);
    const chart2Options = await createChartOptions(generateSeriesForGroup(c2), greenGradient);
    const chart3Options = await createChartOptions(generateSeriesForGroup(c3), redGradient);

    const chart1 = new ApexCharts(document.querySelector("#lineChart1"), chart1Options);
    const chart2 = new ApexCharts(document.querySelector("#lineChart2"), chart2Options);
    const chart3 = new ApexCharts(document.querySelector("#lineChart3"), chart3Options);

    chart1.render();
    chart2.render();
    chart3.render();
}

renderCharts();
