import {getTranslation} from "./translator/DynamicTranslator.js";

console.log("urt script loaded");

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('input[type="range"]').forEach(function(rangeInput, index) {
        const span = rangeInput.previousElementSibling;

        const skillValue = {
            'Non évalué': 0,
            'Non acquis': 20,
            'Partiellement acquis': 40,
            'Presque acquis': 60,
            'Acquis': 80,
            'Parfaitement acquis': 100
        };

        const updateText = async function () {
            const value = rangeInput.value;
            let text;
            let color;

            switch (value) {
                case '0':
                    text = await getTranslation("Not evaluated");
                    color = 'rgb(108, 117, 125)';
                    break;
                case '20':
                    text = await getTranslation("Not acquired");
                    color = 'rgb(220, 53, 69)';
                    break;
                case '40':
                    text = await getTranslation("Partially acquired");
                    color = 'rgb(255, 193, 7)';
                    break;
                case '60':
                    text = await getTranslation("Almost acquired");
                    color = 'rgb(13, 202, 240)';
                    break;
                case '80':
                    text = await getTranslation("Acquired");
                    color = 'rgb(13, 110, 253)';
                    break;
                case '100':
                    text = await getTranslation("Perfectly acquired");
                    color = 'rgb(25, 160, 84)';
                    break;
                default:
                    text = await getTranslation("Not evaluated");
                    color = 'rgb(108, 117, 125)';
            }
            span.textContent = text;

            const styleSheet = document.styleSheets[0];
            const selector = `#${rangeInput.id}::-webkit-slider-runnable-track`;

            let ruleIndex = -1;
            for (let i = 0; i < styleSheet.cssRules.length; i++) {
                if (styleSheet.cssRules[i].selectorText === selector) {
                    ruleIndex = i;
                    break;
                }
            }

            const rule = `${selector} { background: ${color}; }`;

            if (ruleIndex !== -1) {
                styleSheet.deleteRule(ruleIndex);
                styleSheet.insertRule(rule, ruleIndex);
            } else {
                styleSheet.insertRule(rule, styleSheet.cssRules.length);
            }
        }

        rangeInput.addEventListener('input', updateText);

        rangeInput.value = skillValue[list[index]['note']] ?? 0;
        updateText();
    });
});
