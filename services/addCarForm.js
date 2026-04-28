// Input elements
const adminForm = document.getElementById("admin-form");
const carName = document.getElementById("car-name");
const carModel = document.getElementById("car-model");
const carYear = document.getElementById("car-year");
const carType = document.getElementById("car-type");
const carSeats = document.getElementById("car-seats");
const carFuel = document.getElementById("car-fuel");
const carPower = document.getElementById("car-power");
const carAcceleration = document.getElementById("car-acceleration");
const carMaxSpeed = document.getElementById("car-max-speed");
const carPrice = document.getElementById("car-price");
const carColors = document.querySelectorAll("input[name='colors[]']");
const carImage = document.getElementById("car-image");

// Error elements
const carNameError = document.getElementById("car-name-error");
const carYearError = document.getElementById("car-year-error");
const carPriceError = document.getElementById("car-price-error");
const carPowerError = document.getElementById("car-power-error");
const carAccelerationError = document.getElementById("car-acceleration-error");
const carMaxSpeedError = document.getElementById("car-max-speed-error");
const carColorError = document.getElementById("car-color-error");
const carImageError = document.getElementById("car-image-error");

const nameValidate = () => {
  const value = carName.value.trim();

  if (!value) {
    carNameError.textContent = "Поле не може бути порожнім";
  } else {
    carNameError.textContent = "";
  }

  carNameError.hidden = !carNameError.textContent;
};

const yearValidate = () => {
  const value = carYear.value.trim();
  const currentYear = new Date().getFullYear();

  if (!value) {
    carYearError.textContent = "Поле не може бути порожнім";
  } else if (isNaN(value) || value < 2020 || value > currentYear + 1) {
    carYearError.textContent = `Рік має бути числом от 2020 до ${currentYear + 1}`;
  } else {
    carYearError.textContent = "";
  }

  carYearError.hidden = !carYearError.textContent;
};

const colorValidate = () => {
  const selectedColor = Array.from(carColors).find((color) => color.checked);
  if (!selectedColor) {
    carColorError.textContent = "Оберіть колір";
  } else {
    carColorError.textContent = "";
  }

  carColorError.hidden = !carColorError.textContent;
};

const imageValidate = () => {
  const value = carImage.value.trim();
  const urlRegex = /^(https?:\/\/.*\.(?:png|jpg|jpeg|gif|svg|webp))$/i;

  if (!value) {
    carImageError.textContent = "Поле не може бути порожнім";
  } else if (!urlRegex.test(value)) {
    carImageError.textContent = "Некоректний URL зображення";
  } else {
    carImageError.textContent = "";
  }

  carImageError.hidden = !carImageError.textContent;
};

const shouldBeGreaterThanZeroValidate = (field, errorElement) => {
  const value = field.value.trim();

  if (!value) {
    errorElement.textContent = "Поле не може бути порожнім";
  } else if (isNaN(value) || value <= 0) {
    errorElement.textContent = "Значення має бути більше за 0";
  } else {
    errorElement.textContent = "";
  }

  errorElement.hidden = !errorElement.textContent;
};

// Registration form validation
adminForm.addEventListener("input", (e) => {
  switch (e.target) {
    case carName:
      nameValidate();
      break;
    case carYear:
      yearValidate();
      break;
    case carPower:
      shouldBeGreaterThanZeroValidate(carPower, carPowerError);
      break;
    case carAcceleration:
      shouldBeGreaterThanZeroValidate(carAcceleration, carAccelerationError);
      break;
    case carMaxSpeed:
      shouldBeGreaterThanZeroValidate(carMaxSpeed, carMaxSpeedError);
      break;
    case carPrice:
      shouldBeGreaterThanZeroValidate(carPrice, carPriceError);
      break;
    case carImage:
      imageValidate();
      break;
    default:
      break;
  }
});

adminForm.addEventListener("change", (e) => {
  if (e.target.name === "colors[]") {
    colorValidate();
  }
});

adminForm.addEventListener("submit", (e) => {
  nameValidate();
  yearValidate();
  shouldBeGreaterThanZeroValidate(carPower, carPowerError);
  shouldBeGreaterThanZeroValidate(carAcceleration, carAccelerationError);
  shouldBeGreaterThanZeroValidate(carMaxSpeed, carMaxSpeedError);
  shouldBeGreaterThanZeroValidate(carPrice, carPriceError);
  colorValidate();
  imageValidate();

  if (
    carNameError.textContent ||
    carYearError.textContent ||
    carPowerError.textContent ||
    carAccelerationError.textContent ||
    carMaxSpeedError.textContent ||
    carPriceError.textContent ||
    carColorError.textContent ||
    carImageError.textContent
  ) {
    e.preventDefault();
    return;
  }
});

// Errors clear on reset
adminForm.addEventListener("reset", () => {
  carNameError.textContent = "";
  carYearError.textContent = "";
  carPowerError.textContent = "";
  carAccelerationError.textContent = "";
  carMaxSpeedError.textContent = "";
  carPriceError.textContent = "";
  carColorError.textContent = "";
  carImageError.textContent = "";

  carNameError.hidden = true;
  carYearError.hidden = true;
  carPowerError.hidden = true;
  carAccelerationError.hidden = true;
  carMaxSpeedError.hidden = true;
  carPriceError.hidden = true;
  carColorError.hidden = true;
  carImageError.hidden = true;
});
