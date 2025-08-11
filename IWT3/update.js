function checkFields() {
    // Get all input fields by their IDs
    var username = document.getElementById('username').value;
    var fname = document.getElementById('fname').value;
    var lname = document.getElementById('lname').value;
    var email = document.getElementById('email').value;
    var contact = document.getElementById('contact').value;
    var pwd = document.getElementById('pwd').value;

    // Get the save changes button
    var saveBtn = document.getElementById('submitButton');

    
    if (username || fname || lname || email || contact || pwd) {
        saveBtn.disabled = false; 
    } else {
        saveBtn.disabled = true;  
    }
}
