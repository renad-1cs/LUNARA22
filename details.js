const detailsMessage = document.getElementById('detailsMessage');
const detailsContent = document.getElementById('detailsContent');
const productId = Number(new URLSearchParams(window.location.search).get('id'));

function detailText(id, value) {
  document.getElementById(id).textContent = value;
}

async function loadProduct() {
  if (!Number.isInteger(productId) || productId < 1) {
    detailsMessage.textContent = 'Please choose a product from the collection.';
    return;
  }

  try {
    const response = await fetch('php/product_api.php?id=' + productId);
    const product = await response.json();

    if (!response.ok) {
      throw new Error(product.error || 'Could not load this product.');
    }

    detailText('crumbName', product.name);
    detailText('detailName', product.name);
    detailText('detailCategory', product.category.toUpperCase());
    detailText('detailPrice', 'SAR ' + Number(product.price).toFixed(2));
    detailText('detailDescription', product.description);
    detailText('detailMaterial', product.material);
    detailText('detailColor', product.color);
    detailText('detailSize', product.size);
    detailText('detailTableCategory', product.category);

    const image = document.getElementById('detailImage');
    image.src = product.image.startsWith('images/products/') ? product.image : 'images/category-rings.svg';
    image.alt = product.name;
    detailsMessage.hidden = true;
    detailsContent.hidden = false;
    document.title = product.name + ' | LUNARA';
  } catch (error) {
    detailsMessage.textContent = error.message || 'Could not load this product.';
    detailsMessage.classList.add('notice-error');
  }
}

const infoButton = document.getElementById('showInfo');
const careTips = document.getElementById('careTips');

if (infoButton && careTips) {
  infoButton.setAttribute('aria-expanded', 'false');
  infoButton.addEventListener('click', function () {
    careTips.hidden = !careTips.hidden;
    infoButton.textContent = careTips.hidden ? 'View Care Tips ↗' : 'Hide Care Tips ↑';
    infoButton.setAttribute('aria-expanded', String(!careTips.hidden));
  });
}

loadProduct();
