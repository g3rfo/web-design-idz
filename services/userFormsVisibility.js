function showLogin() {
  const loginForm = document.getElementById("form-login");
  const registerForm = document.getElementById("form-register");

  if (!loginForm || !registerForm) {
    return;
  }

  const loginErrors = loginForm.querySelectorAll(".field-error");
  loginErrors.forEach((error) => (error.textContent = ""));

  loginForm.hidden = false;
  registerForm.hidden = true;
}

function showRegister() {
  const loginForm = document.getElementById("form-login");
  const registerForm = document.getElementById("form-register");

  if (!loginForm || !registerForm) {
    return;
  }

  const registerErrors = registerForm.querySelectorAll(".field-error");
  registerErrors.forEach((error) => (error.textContent = ""));

  loginForm.hidden = true;
  registerForm.hidden = false;
}
