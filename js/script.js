document.addEventListener('DOMContentLoaded', function() {
    
    const searchInput = document.getElementById('searchInput');
    const bikesGrid = document.getElementById('bikesGrid');
    
    if(searchInput && bikesGrid) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const bikeCards = bikesGrid.querySelectorAll('.bike-card');
            
            bikeCards.forEach(card => {
                const bikeName = card.getAttribute('data-name');
                if(bikeName.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
});