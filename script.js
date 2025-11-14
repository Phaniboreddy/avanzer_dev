document.addEventListener('DOMContentLoaded', function() {
  const loginForm = document.getElementById('loginForm');
  const errorMsg = document.getElementById('error-msg');

  // Predefined credentials
  const validUsername = "user123";
  const validPassword = "pass123";

  loginForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const username = loginForm.querySelector('input[type="text"]').value;
    const password = loginForm.querySelector('input[type="password"]').value;

    if(username === validUsername && password === validPassword){
      window.location.href = 'dashboard.html';
    } else {
      errorMsg.textContent = "Invalid username or password!";
    }
  });
});
