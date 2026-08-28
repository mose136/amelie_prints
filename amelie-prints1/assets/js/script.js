document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm)) e.preventDefault();
  });
});
document.querySelectorAll('input[type=file]').forEach(input => {
  input.addEventListener('change', () => {
    if (input.files[0] && input.files[0].size > 10*1024*1024) {
      alert('Maximum file size is 10MB.'); input.value='';
    }
  });
});
