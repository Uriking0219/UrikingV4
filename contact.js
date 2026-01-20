document.addEventListener('DOMContentLoaded', function() {
    // Update contact form fields 
    function updateFormFields() {
        var reason = document.getElementById('contact-reason').value;
        var IssueDiv = document.getElementById('IssueDiv');
        var feedbackDiv = document.getElementById('feedbackDiv');
        var JobDiv = document.getElementById('JobDiv');
        
        IssueDiv.style.display = 'none';
        feedbackDiv.style.display = 'none';
        JobDiv.style.display='none';

        if (reason === 'issue') {
            IssueDiv.style.display = 'block';
        } else if (reason === 'feedback') {
            feedbackDiv.style.display = 'block';
        }
        else if (reason === 'job') {
            JobDiv.style.display = 'block';
        }
    }
    // Attach the updateFormFields function to the window object to make it globally accessible
    window.updateFormFields = updateFormFields;
});