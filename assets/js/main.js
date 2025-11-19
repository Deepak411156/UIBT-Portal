document.getElementById('themeToggle')?.addEventListener('click', function(){
  document.body.classList.toggle('bg-dark');
  document.body.classList.toggle('text-white');
  this.textContent = this.textContent === 'Dark' ? 'Light' : 'Dark';
});