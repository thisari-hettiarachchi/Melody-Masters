document.addEventListener("DOMContentLoaded", () => {
    // Debugging: log elements to ensure they're being selected correctly
    const profile = document.querySelector('.profile-detail');
    const searchform = document.querySelector('.search-form'); // Adjust the selector based on your layout
    const navbar = document.querySelector('.navbar'); // Adjust the selector based on your layout

    console.log(profile); // Log profile to see if it's found
    console.log(searchform); // Log searchform to see if it's found
    console.log(navbar); // Log navbar to see if it's found

    // Event listener for the user button click
    document.querySelector('#user-btn').onclick = () => {
        console.log('User button clicked'); // Log when the button is clicked
        if (profile) {
            profile.classList.toggle('active');
        }
        if (searchform) {
            searchform.classList.remove('active');
        }
        if (navbar) {
            navbar.classList.remove('active');
        }
    };
});
