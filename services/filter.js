// Filter elements
const form = document.getElementById("filter-form");
const cards = document.querySelectorAll(".car-card");
const searchInput = document.querySelector(".search-input");
const priceSlider = document.querySelector(".price-slider");
const priceDisplay = document.querySelector(".price-range-value");

// Sort elements
const sortSelect = document.getElementById("cars-sort");
const grid = document.querySelector(".cars-grid");

// Get values of checked checkboxes
function getCheckedValues(name) {
  return Array.from(
    document.querySelectorAll(`input[name="${name}[]"]:checked`),
  ).map((input) => input.id.split("-")[1]);
}

// Filter function
function filterCars() {
  const search = searchInput.value.toLowerCase();

  const models = getCheckedValues("model").map((v) => v.toLowerCase());
  const types = getCheckedValues("type").map((v) => v.toLowerCase());
  const seats = getCheckedValues("seats").map((v) => parseInt(v));
  const fuels = getCheckedValues("fuel").map((v) => v.toLowerCase());
  const colors = getCheckedValues("color").map((v) => v.toLowerCase());

  const maxPrice = parseInt(priceSlider.value);

  cards.forEach((card) => {
    const name = card.dataset.name.toLowerCase();
    const model = card.dataset.model.toLowerCase();
    const type = card.dataset.type.toLowerCase();
    const carSeats = parseInt(card.dataset.seats);
    const fuel = card.dataset.fuel.toLowerCase();

    const carColors = card.dataset.colors
      .split(",")
      .map((c) => c.toLowerCase());

    const price = parseInt(card.dataset.price);

    let visible = true;

    if (search && !name.includes(search)) visible = false;
    if (models.length && !models.includes(model)) visible = false;
    if (types.length && !types.includes(type)) visible = false;
    if (seats.length && !seats.includes(carSeats)) visible = false;
    if (fuels.length && !fuels.includes(fuel)) visible = false;

    if (colors.length && !colors.some((c) => carColors.includes(c)))
      visible = false;

    if (price > maxPrice) visible = false;

    card.classList.toggle("hidden-car-card", !visible);
  });

  updateCount();
  sortCars();
}

// Update count of visible cars
function updateCount() {
  const visibleCards = document.querySelectorAll(
    ".car-card:not(.hidden-car-card)",
  );
  document.querySelector(".cars-count").textContent =
    "Автомобілів: " + visibleCards.length;
}

// Debounce function
function debounce(fn, delay = 500) {
  let timeout;

  return function (...args) {
    clearTimeout(timeout);

    timeout = setTimeout(() => {
      fn.apply(this, args);
    }, delay);
  };
}

const debouncedFilter = debounce(filterCars);

// Sort function
function sortCars() {
  const sortType = sortSelect.value;

  const visibleCards = Array.from(cards).filter(
    (card) => !card.classList.contains("hidden-car-card"),
  );

  let sorted = [...visibleCards];

  switch (sortType) {
    case "price-asc":
      sorted.sort((a, b) => a.dataset.price - b.dataset.price);
      break;
    case "price-desc":
      sorted.sort((a, b) => b.dataset.price - a.dataset.price);
      break;
    case "new":
      sorted.sort(
        (a, b) => (b.dataset.new === "true") - (a.dataset.new === "true"),
      );
      break;
    default:
      sorted.sort((a, b) => a.id - b.id);
      break;
  }

  sorted.forEach((card) => grid.appendChild(card));
}

// Event listeners
searchInput.addEventListener("input", debouncedFilter);
priceSlider.addEventListener("input", debouncedFilter);

form.addEventListener("change", filterCars);

sortSelect.addEventListener("change", sortCars);

// Price display
priceSlider.addEventListener("input", (e) => {
  priceDisplay.textContent = Number(e.target.value).toLocaleString() + "  грн";
});

// Reset filters
form.addEventListener("reset", () => {
  setTimeout(() => {
    filterCars();
    priceDisplay.textContent =
      Number(priceSlider.max).toLocaleString() + "  грн";
  }, 0);
});
