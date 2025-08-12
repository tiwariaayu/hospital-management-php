function showForm(formId) {
    // Hide all forms first
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    
    // Show the selected form
    document.getElementById(formId).classList.add("active");
    
    // Update session storage to remember which form is active
    if (formId === 'login-form') {
        sessionStorage.setItem('activeForm', 'login');
    } else if (formId === 'register-form') {
        sessionStorage.setItem('activeForm', 'register');
    }
}