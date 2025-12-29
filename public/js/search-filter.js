function setupLiveSearch(searchInputId, searchUrl) {
  const searchInput = document.getElementById(searchInputId);
  if (!searchInput) return;

  let timeout = null;

  searchInput.addEventListener('input', function() {
    clearTimeout(timeout);
    
    timeout = setTimeout(() => {
      const searchTerm = this.value;
      
      // Jika mau pakai AJAX, uncomment ini:
      // fetch(`${searchUrl}?search=${searchTerm}`)
      //   .then(response => response.json())
      //   .then(data => {
      //     // Update table body dengan data baru
      //     updateTable(data);
      //   });

      // Untuk sekarang, biarkan form submit biasa saja
    }, 500);
  });
}
