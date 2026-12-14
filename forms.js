const statusBox = document.getElementById('formStatus');
const formStatus = new URLSearchParams(window.location.search).get('status');
const messages = {
  success: 'Thank you! Your information was saved successfully.',
  invalid: 'Please check the fields and try again.',
  exists: 'This email address is already registered.',
  database: 'The database is not available. Please check the MySQL connection.'
};

if (statusBox && messages[formStatus]) {
  statusBox.hidden = false;
  statusBox.textContent = messages[formStatus];
  statusBox.classList.add(formStatus === 'success' ? 'notice-success' : 'notice-error');
}

function isEmail(value) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

const contactForm = document.getElementById('contactForm');
if (contactForm) {
  contactForm.addEventListener('submit', function (event) {
    const name = document.getElementById('contactName');
    const email = document.getElementById('contactEmail');
    const subject = document.getElementById('contactSubject');
    const message = document.getElementById('contactMessage');
    const error = document.getElementById('contactError');
    error.textContent = '';

    if (name.value.trim() === '') {
      error.textContent = 'Please enter your full name.';
      name.focus();
    } else if (!isEmail(email.value.trim())) {
      error.textContent = 'Please enter a valid email address.';
      email.focus();
    } else if (subject.value === '') {
      error.textContent = 'Please choose a subject.';
      subject.focus();
    } else if (message.value.trim().length < 10) {
      error.textContent = 'Your message should be at least 10 characters.';
      message.focus();
    }

    if (error.textContent !== '') {
      event.preventDefault();
    }
  });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', function (event) {
    const name = document.getElementById('registerName');
    const email = document.getElementById('registerEmail');
    const password = document.getElementById('registerPassword');
    const confirm = document.getElementById('confirmPassword');
    const error = document.getElementById('registerError');
    error.textContent = '';

    if (name.value.trim() === '') {
      error.textContent = 'Please enter your full name.';
      name.focus();
    } else if (!isEmail(email.value.trim())) {
      error.textContent = 'Please enter a valid email address.';
      email.focus();
    } else if (password.value.length < 8) {
      error.textContent = 'Your password must have at least 8 characters.';
      password.focus();
    } else if (password.value !== confirm.value) {
      error.textContent = 'The passwords do not match.';
      confirm.focus();
    }

    if (error.textContent !== '') {
      event.preventDefault();
    }
  });
}
