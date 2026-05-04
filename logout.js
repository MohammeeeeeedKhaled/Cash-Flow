const logOutBtn = document.getElementById('logout');
logOutBtn.addEventListener('click', () => {
    fetch("logout.php", { method: "POST" })
        .then(response => {
            if (response.ok) {
                window.location.href = 'index.html';
            } else {
                console.error("Logout failed.");
            }
        });
});
