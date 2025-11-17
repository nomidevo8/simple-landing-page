function increaseValue() {
  const input = document.getElementById('page-count');
  let value = parseInt(input.value);
  value = value + 4;
  if (value <= 100) {
    input.value = value;
  }
}

function decreaseValue() {
  const input = document.getElementById('page-count');
  let value = parseInt(input.value);
  value = value - 4;
  if (value >= 4) {
    input.value = value;
  }
}

document.querySelectorAll('.dev-option-card').forEach(card => {
  card.addEventListener('click', function() {
    const radio = this.querySelector('input[type="radio"]');
    if (radio) {
      radio.checked = true;
    }
  });
});

document.getElementById('dev-project-form').addEventListener('submit', function(e) {
  e.preventDefault();
  alert('Thank you for your submission! We will review your project requirements and send you a detailed quote within 24 hours.');
});



// summary part 
// ===== PRICE CALCULATION LOGIC =====
const summary = {
  base: document.querySelectorAll('.dev-price-row')[0].querySelector('span:last-child'),
  design: document.querySelectorAll('.dev-price-row')[1].querySelector('span:last-child'),
  extras: document.querySelectorAll('.dev-price-row')[2].querySelector('span:last-child'),
  total: document.querySelector('.dev-price-row.dev-total span:last-child')
};

function updateSummary() {
  // 1. Pages
  const pages = parseInt(document.getElementById('page-count').value) || 4;

  // 2. Quantity
  const qtySelect = document.querySelector('[name="quantity"]');
  const quantity = qtySelect.value === 'custom' ? 1000 : parseInt(qtySelect.value) || 1000;

  // 3. Base printing cost (example formula)
  let basePrice = 0;
  if (quantity <= 250) basePrice = pages * 8;
  else if (quantity <= 1000) basePrice = pages * 6;
  else basePrice = pages * 4.5;

  // 4. Design cost
  const designOption = document.querySelector('[name="artwork_option"]:checked')?.value || 'supply-own';
  const designPrices = {
    'supply-own': 0,
    'basic-design': 150,
    'professional-design': 300,
    'premium-design': 500
  };
  const designCost = designPrices[designOption] * (pages / 4); // per spread

  // 5. Additional options
  let extras = 0;
  if (document.querySelector('[name="lamination"]').checked) extras += 75;
  if (document.querySelector('[name="spot_uv"]').checked) extras += 120;
  if (document.querySelector('[name="foiling"]').checked) extras += 200;
  if (document.querySelector('[name="die_cutting"]').checked) extras += 150;
  if (document.querySelector('[name="digital_version"]').checked) extras += 250;

  // Custom size extra
  if (document.querySelector('[name="brochure_size"]:checked').value === 'custom') extras += 50;

  // Update DOM
  summary.base.textContent = `£${basePrice.toFixed(2)}`;
  summary.design.textContent = `£${designCost.toFixed(2)}`;
  summary.extras.textContent = `£${extras.toFixed(2)}`;
  const total = basePrice + designCost + extras;
  summary.total.textContent = `£${total.toFixed(2)}`;
}

// Run on every change
document.getElementById('dev-project-form').addEventListener('input', updateSummary);
document.getElementById('dev-project-form').addEventListener('change', updateSummary);

// Initial calculation
updateSummary();