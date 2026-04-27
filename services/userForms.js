// Login form elements
const loginForm = document.getElementById("form-login");
const loginEmail = document.getElementById("login-email");
const loginPassword = document.getElementById("login-password");
const loginEmailError = document.getElementById("login-email-error");
const loginPasswordError = document.getElementById("login-password-error");

// Registration form elements
const registerForm = document.getElementById("form-register");
const regFirstName = document.getElementById("reg-first-name");
const regLastName = document.getElementById("reg-last-name");
const regEmail = document.getElementById("reg-email");
const regPassword = document.getElementById("reg-password");
const regPasswordConfirm = document.getElementById("reg-password-confirm");
const regPolicy = document.getElementById("reg-policy");
const regFirstNameError = document.getElementById("reg-first-name-error");
const regLastNameError = document.getElementById("reg-last-name-error");
const regEmailError = document.getElementById("reg-email-error");
const regPasswordError = document.getElementById("reg-password-error");
const regPasswordConfirmError = document.getElementById(
  "reg-password-confirm-error",
);
const regPolicyError = document.getElementById("reg-policy-error");

// Validation functions
const emailValidate = (field, errorElement) => {
  const emailValue = field.value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!emailValue) {
    errorElement.textContent = "Поле не може бути порожнім";
  } else if (!emailRegex.test(emailValue)) {
    errorElement.textContent = "Некоректний формат пошти";
  } else {
    errorElement.textContent = "";
  }

  errorElement.hidden = !errorElement.textContent;
};

const passwordValidate = (field, errorElement) => {
  const passwordValue = field.value;

  if (!passwordValue) {
    errorElement.textContent = "Поле не може бути порожнім";
  } else if (passwordValue.length < 8) {
    errorElement.textContent = "Пароль має містити мінімум 8 символів";
  } else {
    errorElement.textContent = "";
  }

  errorElement.hidden = !errorElement.textContent;
};

const confirmPasswordValidate = () => {
  const confirmPasswordValue = regPasswordConfirm.value;
  const passwordValue = regPassword.value;

  if (!confirmPasswordValue) {
    regPasswordConfirmError.textContent = "Поле не може бути порожнім";
  } else if (confirmPasswordValue !== passwordValue) {
    regPasswordConfirmError.textContent = "Паролі не співпадають";
  } else {
    regPasswordConfirmError.textContent = "";
  }

  regPasswordConfirmError.hidden = !regPasswordConfirmError.textContent;
};

const policyValidate = () => {
  if (!regPolicy.checked) {
    regPolicyError.textContent = "Ви повинні погодитися з умовами";
  } else {
    regPolicyError.textContent = "";
  }

  regPolicyError.hidden = !regPolicyError.textContent;
};

const notEmptyValidate = (field, errorElement) => {
  const value = field.value.trim();

  if (!value) {
    errorElement.textContent = "Поле не може бути порожнім";
  } else {
    errorElement.textContent = "";
  }
  errorElement.hidden = !errorElement.textContent;
};

// Reset functions
const resetLoginForm = () => {
  loginForm.reset();
  loginEmailError.hidden = true;
  loginPasswordError.hidden = true;
};

const resetRegisterForm = () => {
  registerForm.reset();
  regFirstNameError.hidden = true;
  regLastNameError.hidden = true;
  regEmailError.hidden = true;
  regPasswordError.hidden = true;
  regPasswordConfirmError.hidden = true;
  regPolicyError.hidden = true;
};

// Login form validation
loginForm.addEventListener("input", (e) => {
  switch (e.target) {
    case loginEmail:
      emailValidate(loginEmail, loginEmailError);
      break;
    case loginPassword:
      passwordValidate(loginPassword, loginPasswordError);
      break;
    default:
      break;
  }
});

loginForm.addEventListener("submit", (e) => {
  e.preventDefault();

  emailValidate(loginEmail, loginEmailError);
  passwordValidate(loginPassword, loginPasswordError);

  if (loginEmailError.textContent || loginPasswordError.textContent) {
    return;
  }

  const formData = {
    email: loginEmail.value.trim(),
    password: loginPassword.value.trim(),
    remember: loginForm.querySelector("input[type='checkbox']").checked,
  };

  resetLoginForm();
  console.log("LOGIN DATA:", formData);
});

// Registration form validation
registerForm.addEventListener("input", (e) => {
  switch (e.target) {
    case regFirstName:
      notEmptyValidate(regFirstName, regFirstNameError);
      break;
    case regLastName:
      notEmptyValidate(regLastName, regLastNameError);
      break;
    case regEmail:
      emailValidate(regEmail, regEmailError);
      break;
    case regPassword:
      passwordValidate(regPassword, regPasswordError);
      confirmPasswordValidate();
      break;
    case regPasswordConfirm:
      confirmPasswordValidate();
      break;
    case regPolicy:
      policyValidate();
      break;
    default:
      break;
  }
});

registerForm.addEventListener("submit", (e) => {
  e.preventDefault();

  notEmptyValidate(regFirstName, regFirstNameError);
  notEmptyValidate(regLastName, regLastNameError);
  emailValidate(regEmail, regEmailError);
  passwordValidate(regPassword, regPasswordError);
  confirmPasswordValidate();
  policyValidate();

  if (
    regFirstNameError.textContent ||
    regLastNameError.textContent ||
    regEmailError.textContent ||
    regPasswordError.textContent ||
    regPasswordConfirmError.textContent ||
    regPolicyError.textContent
  ) {
    return;
  }

  const formData = {
    firstName: regFirstName.value.trim(),
    lastName: regLastName.value.trim(),
    email: regEmail.value.trim(),
    password: regPassword.value.trim(),
    policyAgreed: regPolicy.checked,
  };

  resetRegisterForm();
  console.log("REGISTER DATA:", formData);
});
