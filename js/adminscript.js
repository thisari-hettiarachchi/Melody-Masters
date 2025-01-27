document.addEventListener("DOMContentLoaded", () => {

    document.querySelector('#user-btn').onclick = () => {
        profile?.classList.toggle('active');
        searchform?.classList.remove('active');
        navbar?.classList.remove('active');
    };

    document.querySelector('#search-btn').onclick = () => {
        searchform?.classList.toggle('active');
        profile?.classList.remove('active');
        navbar?.classList.remove('active');
    };

    document.querySelector('#menu-btn').onclick = () => {
        navbar?.classList.toggle('active');
        profile?.classList.remove('active');
        searchform?.classList.remove('active');
    };

});
