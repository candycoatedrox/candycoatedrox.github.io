function setLoginModal(tab, modal) {
    if (tab === null) {
        modal.style.display = 'none';
    } else {
        setLoginModalTab(tab);
        modal.style.display = 'block';
    }
}

function setLoginModalTab(tab) {
    document.querySelectorAll('.modalTab').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.modalFormContent').forEach(f => f.classList.remove('active'));

    document.getElementById(tab + "Tab").classList.add('active');
    document.getElementById(tab + "Content").classList.add('active');
}