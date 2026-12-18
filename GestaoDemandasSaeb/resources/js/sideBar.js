const sideBar = document.getElementById('sideBar');
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('open_btn');
    
    if (openBtn && sideBar) {
        openBtn.addEventListener('click', () => {
            console.log('click');
            sideBar.classList.toggle('open-sideBar');
        });
    }
    if (sideBar) {
        sideBar.addEventListener('mouseenter', () => {
            sideBar.classList.add('open-sideBar');
        });
        sideBar.addEventListener('mouseleave', () => {
            sideBar.classList.remove('open-sideBar');
        });
    }
});


