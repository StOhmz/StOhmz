// Enhance form feedback for assessment page
document.addEventListener('DOMContentLoaded', function () {
    var assessmentForm = document.querySelector('form.card');
    if (assessmentForm && window.location.pathname.endsWith('/assessment')) {
        assessmentForm.addEventListener('submit', function (e) {
            // Optionally use AJAX for form submission
            /*
            e.preventDefault();
            const formData = new FormData(assessmentForm);
            fetch('/assessment', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                document.body.innerHTML = html; // Reload new HTML
            });
            */
        });
    }
});