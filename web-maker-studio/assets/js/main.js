document.addEventListener('DOMContentLoaded', () => {
  const slides = document.querySelectorAll('.slide');
  const prevBtn = document.getElementById('prevSlide');
  const nextBtn = document.getElementById('nextSlide');
  let slideIndex = 0;

  function showSlide(index) {
    if (!slides.length) return;
    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === index);
    });
  }

  prevBtn?.addEventListener('click', () => {
    slideIndex = (slideIndex - 1 + slides.length) % slides.length;
    showSlide(slideIndex);
  });

  nextBtn?.addEventListener('click', () => {
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide(slideIndex);
  });

  const contactForm = document.getElementById('contactForm');
  const validationMsg = document.getElementById('clientValidationMsg');

  contactForm?.addEventListener('submit', (event) => {
    const name = document.getElementById('sender_name')?.value.trim() || '';
    const email = document.getElementById('sender_email')?.value.trim() || '';
    const message = document.getElementById('message')?.value.trim() || '';

    if (!name || !message) {
      event.preventDefault();
      validationMsg.textContent = 'Nama dan pesan wajib diisi.';
      return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      event.preventDefault();
      validationMsg.textContent = 'Format email belum valid.';
      return;
    }

    validationMsg.textContent = '';
  });
});