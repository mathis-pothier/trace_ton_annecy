const openButtons = document.querySelectorAll('[data-dialog]'); 

for (const button of openButtons) {
    button.addEventListener('click', function() {
        const dialogId = button.dataset.dialog;
        document.getElementById(dialogId).showModal();
    });
};
        