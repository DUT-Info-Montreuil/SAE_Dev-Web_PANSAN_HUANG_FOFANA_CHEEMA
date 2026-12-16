document.querySelectorAll('.btn-copy').forEach((button) => {
  const card = button.closest('.ressource-card');
  const content = card.querySelector('.result-ressource-code');

  button.addEventListener('click', () => {
    navigator.clipboard.writeText(content.textContent);
    button.textContent = "Copié !";
  });
});
