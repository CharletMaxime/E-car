console.log("popoverHandler loaded");
document.addEventListener('DOMContentLoaded', function () {
    const popoverTrigger = document.getElementById('helpPopover');
    const popoverContent = document.getElementById('popoverContent').innerHTML;

    new bootstrap.Popover(popoverTrigger, {
        content: popoverContent,
        html: true, // Permet le rendu HTML
        placement: 'left', // Positionnement
        trigger: 'hover focus' // Activation au survol ou au focus
    });
});
