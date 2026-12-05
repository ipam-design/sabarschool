// No submission endpoint is specified. Keep the form local and be explicit.
document.querySelector('.signup form').addEventListener('submit', event => {
  event.preventDefault();
  document.querySelector('#signup-status').textContent = 'Preview only — no email has been sent.';
});
// Browse the supplied four covers without inventing additional resources.
const gallery = document.querySelector('.book-gallery');
document.querySelectorAll('[data-direction]').forEach(button => {
  button.addEventListener('click', () => {
    if (Number(button.dataset.direction) > 0) gallery.append(gallery.firstElementChild);
    else gallery.prepend(gallery.lastElementChild);
  });
});
