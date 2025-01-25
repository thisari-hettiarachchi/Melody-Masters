
    document.addEventListener('DOMContentLoaded', () => {
        const userBtn = document.getElementById('user-btn');
        const profileDetail = document.querySelector('.profile-detail');

        userBtn.addEventListener('click', () => {
            profileDetail.classList.toggle('active');
        });
    });