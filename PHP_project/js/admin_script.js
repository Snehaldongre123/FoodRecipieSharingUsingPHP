// Run after DOM loaded
document.addEventListener('DOMContentLoaded', () => {

    // Profile dropdown toggle
    const userBtn = document.getElementById('user-btn');
    const userBox = document.querySelector('.profile-detail');

    if (userBtn && userBox) {
        userBtn.addEventListener('click', () => {
            userBox.classList.toggle('active');
        });
    }

    // Sidebar toggle
    const toggleBtn = document.querySelector('.toggle-btn');
    const sidebar = document.querySelector('.sidebar-container');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

});
