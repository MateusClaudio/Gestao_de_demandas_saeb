document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('open_btn');
    const sideBar = document.getElementById('sideBar');

    if (openBtn && sideBar) {
        openBtn.addEventListener('click', () => {
            console.log('click');
            sideBar.classList.toggle('open-sideBar');
        });
    }
});