<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Models — Porsche</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <!-- Header -->
    <header class="site-header">
      <div class="header-inner">
        <a href="index.php" class="logo">PORSCHE</a>
        <nav>
          <ul class="nav">
            <li><a href="index.php">Головна</a></li>
            <li><a href="catalogue.php" class="active">Моделі</a></li>
            <li><a href="index.php#about">Про нас</a></li>
            <li><a href="admin-cars.php">Адмінська панель</a></li>
          </ul>
        </nav>
        <div class="header-actions">
          <a href="auth.php">Вхід</a>
          <a href="auth.php#register" class="btn btn-accent">Реєстрація</a>
        </div>
      </div>
    </header>

    <!-- Catalogue Hero -->
    <section class="catalogue-hero">
      <div class="catalogue-hero-inner">
        <h1>Модельний ряд Porsche.</h1>
        <p>
          Від культового 911 до повністю електричного Taycan — ознайомтеся з усіма сучасними моделями та конфігураціями. Знайдіть Porsche, створений саме для вас.
        </p>
      </div>
    </section>

    <div class="catalogue-layout">
      <!-- Filters -->
      <aside class="filters">
        <form id="filter-form">
          <div class="filter-group">
            <h3>Пошук</h3>
            <input
              type="search"
              class="filter-search search-input"
              placeholder="Carrera, Taycan тощо..."
            />
          </div>

          <div class="filter-group">
            <h3>Модель</h3>
            <ul class="filter-list">
              <li>
                <label>
                  <input type="checkbox" id="model-911" name="model" />
                  <span>911</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="model-taycan" name="model" />
                  <span>Taycan</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="model-panamera" name="model" />
                  <span>Panamera</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="model-macan" name="model" />
                  <span>Macan</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="model-cayenne" name="model" />
                  <span>Cayenne</span>
                </label>
              </li>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Кузов</h3>
            <ul class="filter-list">
              <li>
                <label>
                  <input type="checkbox" id="type-coupe" name="type" />
                  <span>Купе</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="type-convertible" name="type" />
                  <span>Кабріолет</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="type-sedan" name="type" />
                  <span>Седан</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="type-suv" name="type" />
                  <span>SUV</span>
                </label>
              </li>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Кількість місць</h3>
            <ul class="filter-list">
              <li>
                <label>
                  <input type="checkbox" id="places-2" name="places" />
                  <span>2</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="places-4" name="places" />
                  <span>4</span>
                </label>
              </li>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Паливо</h3>
            <ul class="filter-list">
              <li>
                <label>
                  <input type="checkbox" id="fuel-gasoline" name="fuel" />
                  <span>Бензин</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="fuel-hybrid" name="fuel" />
                  <span>Гібридний привід</span>
                </label>
              </li>
              <li>
                <label>
                  <input type="checkbox" id="fuel-electric" name="fuel" />
                  <span>Електричний</span>
                </label>
              </li>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Колір</h3>
            <div class="color-swatches">
              <label title="Black">
                <input type="checkbox" id="color-black" name="color" />
                <span class="swatch swatch-black"></span>
              </label>
              <label title="White">
                <input type="checkbox" id="color-white" name="color" />
                <span class="swatch swatch-white"></span>
              </label>
              <label title="Silver">
                <input type="checkbox" id="color-silver" name="color" />
                <span class="swatch swatch-silver"></span>
              </label>
              <label title="Red">
                <input type="checkbox" id="color-red" name="color" />
                <span class="swatch swatch-red"></span>
              </label>
              <label title="Blue">
                <input type="checkbox" id="color-blue" name="color" />
                <span class="swatch swatch-blue"></span>
              </label>
              <label title="Yellow">
                <input type="checkbox" id="color-yellow" name="color" />
                <span class="swatch swatch-yellow"></span>
              </label>
              <label title="Green">
                <input type="checkbox" id="color-green" name="color" />
                <span class="swatch swatch-green"></span>
              </label>
            </div>
          </div>

          <div class="filter-group">
            <h3>Ціна</h3>
            <input
              type="range"
              class="price-slider"
              min="50000"
              max="300000"
              step="5000"
              value="300000"
            />
            <div class="price-display">
              <span>$50,000</span>
              <span>$300,000</span>
            </div>
          </div>

          <button type="reset" class="filter-reset">Очистити всі фільтри</button>
        </form>
      </aside>

      <!-- Catalogue -->
      <main>
        <div class="cars-toolbar">
          <?php
            $cars = json_decode(file_get_contents("carsCatalogue.json"), true);
            echo '<span class="cars-count">Автомобілів: ' . count($cars) . '</span>';
          ?>
          <select class="cars-sort" aria-label="Sort">
            <option>Рекомендовані</option>
            <option>Від дешевих до дорогих</option>
            <option>Від дорогих до дешевих</option>
            <option>Нові першими</option>
          </select>
        </div>

        <div class="cars-grid">
          <?php
            foreach ($cars as $car) {
              echo '
                <a href="#" class="car-card" id="car-' . $car["id"] . '">
                  <div class="car-image" style="background-image: url(\'' . $car["image"] . '\')">
                    ' . ($car["isNew"] ? '<span class="car-badge">Новинка</span>' : '') . '
                    ' . ($car["isElectric"] ? '<span class="car-badge">Electric</span>' : '') . '
                  </div>
                  <div class="car-info">
                    <div class="car-type">' . ucfirst($car["type"]) . ' · ' . $car["model"] . '</div>
                    <h3 class="car-name">' . $car["name"] . '</h3>
                    <div class="car-meta">
                      <div>
                        <span class="car-price-from">Від</span>
                        <span class="car-price">' . number_format($car["price"]) . ' грн</span>
                      </div>
                      <div class="car-color-dots">';
                        foreach ($car["colors"] as $color) {
                          echo '<span class="car-color-dot" style="background:' . $color . '"></span>';
                        }
                      echo '</div>
                    </div>
                  </div>
                </a>
              ';
            }
          ?>
        
          <!-- <a href="#" class="car-card" data-name="911 Carrera" data-model="911" data-type="coupe" data-color="white silver" data-price="120000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80')">
              <span class="car-badge">Новинка</span>
            </div>
            <div class="car-info">
              <div class="car-type">Coupe · 911</div>
              <h3 class="car-name">911 Carrera</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$120,400</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#f5f5f5"></span>
                  <span class="car-color-dot" style="background:#c0c5cc"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="911 Turbo S" data-model="911" data-type="coupe" data-color="black red" data-price="230000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1611821064430-0d40291922d2?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">Coupe · 911</div>
              <h3 class="car-name">911 Turbo S</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$230,400</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#1a1a1a"></span>
                  <span class="car-color-dot" style="background:#c5142b"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="911 Targa 4" data-model="911" data-type="convertible" data-color="silver blue" data-price="140000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1614200187524-dc4b892acf16?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">Convertible · 911</div>
              <h3 class="car-name">911 Targa 4</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$140,300</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#c0c5cc"></span>
                  <span class="car-color-dot" style="background:#21487a"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="718 Cayman" data-model="718" data-type="coupe" data-color="yellow black" data-price="68000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1544636331-e26879cd4d9b?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">Coupe · 718</div>
              <h3 class="car-name">718 Cayman</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$68,300</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#f0e500"></span>
                  <span class="car-color-dot" style="background:#1a1a1a"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="718 Boxster" data-model="718" data-type="convertible" data-color="red white" data-price="71000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">Convertible · 718</div>
              <h3 class="car-name">718 Boxster</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$71,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#c5142b"></span>
                  <span class="car-color-dot" style="background:#f5f5f5"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="Taycan" data-model="Taycan" data-type="electric" data-color="white silver" data-price="92000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=900&q=80')">
              <span class="car-badge">Electric</span>
            </div>
            <div class="car-info">
              <div class="car-type">Sedan · Taycan</div>
              <h3 class="car-name">Taycan</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$92,500</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#f5f5f5"></span>
                  <span class="car-color-dot" style="background:#c0c5cc"></span>
                </div>
              </div>
            </div>
          </a> -->
<!-- 
          <a href="#" class="car-card" data-name="Taycan Turbo S" data-model="Taycan" data-type="electric" data-color="black blue" data-price="190000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1623861397259-410ec5f80140?auto=format&fit=crop&w=900&q=80')">
              <span class="car-badge">Electric</span>
            </div>
            <div class="car-info">
              <div class="car-type">Sedan · Taycan</div>
              <h3 class="car-name">Taycan Turbo S</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$190,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#1a1a1a"></span>
                  <span class="car-color-dot" style="background:#21487a"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="Panamera" data-model="Panamera" data-type="sedan" data-color="black silver" data-price="105000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1580414155951-8c0e3a5deca8?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">Sedan · Panamera</div>
              <h3 class="car-name">Panamera</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$105,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#1a1a1a"></span>
                  <span class="car-color-dot" style="background:#c0c5cc"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- <a href="#" class="car-card" data-name="Macan" data-model="Macan" data-type="suv" data-color="white blue" data-price="62000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">SUV · Macan</div>
              <h3 class="car-name">Macan</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$62,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#f5f5f5"></span>
                  <span class="car-color-dot" style="background:#21487a"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- Macan Electric -->
          <!-- <a href="#" class="car-card" data-name="Macan Electric" data-model="Macan" data-type="electric" data-color="white green" data-price="80000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1617814086367-cd25b3b3a3a8?auto=format&fit=crop&w=900&q=80')">
              <span class="car-badge">Electric</span>
            </div>
            <div class="car-info">
              <div class="car-type">SUV · Macan</div>
              <h3 class="car-name">Macan Electric</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$80,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#f5f5f5"></span>
                  <span class="car-color-dot" style="background:#2f5d3c"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- Cayenne -->
          <!-- <a href="#" class="car-card" data-name="Cayenne" data-model="Cayenne" data-type="suv" data-color="black white" data-price="85000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="car-info">
              <div class="car-type">SUV · Cayenne</div>
              <h3 class="car-name">Cayenne</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$85,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#1a1a1a"></span>
                  <span class="car-color-dot" style="background:#f5f5f5"></span>
                </div>
              </div>
            </div>
          </a> -->

          <!-- Cayenne Turbo GT -->
          <!-- <a href="#" class="car-card" data-name="Cayenne Turbo GT" data-model="Cayenne" data-type="suv" data-color="red black" data-price="200000">
            <div class="car-image" style="background-image: url('https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&w=900&q=80')">
              <span class="car-badge">Turbo GT</span>
            </div>
            <div class="car-info">
              <div class="car-type">SUV · Cayenne</div>
              <h3 class="car-name">Cayenne Turbo GT</h3>
              <div class="car-meta">
                <div>
                  <span class="car-price-from">Від</span>
                  <span class="car-price">$200,000</span>
                </div>
                <div class="car-color-dots">
                  <span class="car-color-dot" style="background:#c5142b"></span>
                  <span class="car-color-dot" style="background:#1a1a1a"></span>
                </div>
              </div>
            </div>
          </a> -->
        </div>
      </main>
    </div>

    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-bottom">
          <span>© 2026 Dr. Ing. h.c. F. Porsche AG</span>
          <ul class="footer-bottom-links">
            <li><a href="/">Головна</a></li>
            <li><a href="auth.php">Увійти</a></li>
            <li><a href="admin-cars.php">Адмін</a></li>
          </ul>
        </div>
      </div>
    </footer>
  </body>
</html>
