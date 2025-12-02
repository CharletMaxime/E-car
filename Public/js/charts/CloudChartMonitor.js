import {getTranslation} from '/S3_B1_Papers-Please/public/js/translator/DynamicTranslator.js';

console.log("cloudChart loaded");

const currentMonitorId = getSession().userData.IDUser;

const studentsWithLessons = getStudents().filter(student =>
    getLessons().some(lesson => lesson.idMonitor === currentMonitorId && lesson.idApprentice === student.id)
);

const feedbackByStudents = studentsWithLessons.map(student => {
    const feedbacks = getLessons()
        .filter(lesson => lesson.idApprentice === student.id && lesson.idMonitor === currentMonitorId)
        .flatMap(lesson => lesson.listFeedBack.map(feedback => ({
            lessonId: lesson.id,
            content: feedback.content
        })));
    return {student, feedbacks};
});

console.log(feedbackByStudents);

const stopWords = new Set([
    await getTranslation("then"),
    await getTranslation("to"),
    await getTranslation("none"),
    await getTranslation("also"),
    await getTranslation("other"),
    await getTranslation("before"),
    await getTranslation("with"),
    await getTranslation("to_have"),
    await getTranslation("good"),
    await getTranslation("because"),
    await getTranslation("this"),
    await getTranslation("that"),
    await getTranslation("these"),
    await getTranslation("those"),
    await getTranslation("each"),
    await getTranslation("here"),
    await getTranslation("like"),
    await getTranslation("how"),
    await getTranslation("in"),
    await getTranslation("of_the"),
    await getTranslation("of"),
    await getTranslation("inside"),
    await getTranslation("outside"),
    await getTranslation("since"),
    await getTranslation("two"),
    await getTranslation("should"),
    await getTranslation("must"),
    await getTranslation("therefore"),
    await getTranslation("back"),
    await getTranslation("right"),
    await getTranslation("beginning"),
    await getTranslation("she"),
    await getTranslation("they_feminine"),
    await getTranslation("in_on"),
    await getTranslation("again"),
    await getTranslation("try"),
    await getTranslation("is"),
    await getTranslation("and"),
    await getTranslation("had"),
    await getTranslation("fact"),
    await getTranslation("do"),
    await getTranslation("time"),
    await getTranslation("do_plural"),
    await getTranslation("force"),
    await getTranslation("high"),
    await getTranslation("out"),
    await getTranslation("here"),
    await getTranslation("he"),
    await getTranslation("they"),
    await getTranslation("i"),
    await getTranslation("just"),
    await getTranslation("the_feminine"),
    await getTranslation("the_masculine"),
    await getTranslation("the_plural"),
    await getTranslation("their"),
    await getTranslation("there"),
    await getTranslation("my_feminine"),
    await getTranslation("now"),
    await getTranslation("but"),
    await getTranslation("my_plural"),
    await getTranslation("mine"),
    await getTranslation("less"),
    await getTranslation("my_masculine"),
    await getTranslation("word"),
    await getTranslation("same"),
    await getTranslation("neither"),
    await getTranslation("named"),
    await getTranslation("our"),
    await getTranslation("we"),
    await getTranslation("new_plural"),
    await getTranslation("or"),
    await getTranslation("where"),
    await getTranslation("by"),
    await getTranslation("speech"),
    await getTranslation("not"),
    await getTranslation("people"),
    await getTranslation("can"),
    await getTranslation("few"),
    await getTranslation("piece"),
    await getTranslation("most"),
    await getTranslation("for"),
    await getTranslation("why"),
    await getTranslation("when"),
    await getTranslation("that_which"),
    await getTranslation("which"),
    await getTranslation("which_feminine"),
    await getTranslation("which_feminine_plural"),
    await getTranslation("which_masculine_plural"),
    await getTranslation("who"),
    await getTranslation("his_her_feminine"),
    await getTranslation("without"),
    await getTranslation("his_her_plural"),
    await getTranslation("only"),
    await getTranslation("if"),
    await getTranslation("his"),
    await getTranslation("his_her"),
    await getTranslation("are"),
    await getTranslation("under"),
    await getTranslation("be"),
    await getTranslation("subject"),
    await getTranslation("on"),
    await getTranslation("your_feminine"),
    await getTranslation("while"),
    await getTranslation("so_much"),
    await getTranslation("such"),
    await getTranslation("your_plural"),
    await getTranslation("your_masculine"),
    await getTranslation("all_masculine_plural"),
    await getTranslation("all"),
    await getTranslation("too_much"),
    await getTranslation("very"),
    await getTranslation("you_informal"),
    await getTranslation("value"),
    await getTranslation("way"),
    await getTranslation("see"),
    await getTranslation("go"),
    await getTranslation("your"),
    await getTranslation("you"),
    await getTranslation("seen"),
    await getTranslation("that_demonstrative"),
    await getTranslation("were"),
    await getTranslation("state"),
    await getTranslation("were_first_plural"),
    await getTranslation("been"),
    await getTranslation("to_be"),
    await getTranslation("from"),
    await getTranslation("more"),
    await getTranslation("to_the")
]);

function tokenize(text) {
    return text
        .toLowerCase()
        .replace(/[.,!?;(){}]/g, '') // Supprime la ponctuation
        .split(/\s+/)               // Divise en mots
        .filter(word => word.length > 1 && !stopWords.has(word));
}

const allFeedbacks = feedbackByStudents.flatMap(item => item.feedbacks);

const wordFrequency = {};
allFeedbacks.forEach(feedback => {
    const words = tokenize(feedback.content);
    words.forEach(word => {
        wordFrequency[word] = (wordFrequency[word] || 0) + 1;
    });
});

const topWords = Object.entries(wordFrequency)
    .sort(([, a], [, b]) => b - a)
    .slice(0, 15)
    .map(([word, count]) => ({x: word, y: count}));

const options = {
    series: [{data: topWords}],
    legend: {show: false},
    chart: {
        height: 550,
        type: 'treemap',
        width: '95%'
    }
};

const chart = new ApexCharts(document.querySelector("#cloudChart"), options);
chart.render();
