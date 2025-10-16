// Loading spinner untuk pencarian
function showLoading() {
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mencari...';
    button.disabled = true;
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 2000);
}

// Validasi form pencarian
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('form[action="search.php"]');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const asal = this.querySelector('select[name="asal"]').value;
            const tujuan = this.querySelector('select[name="tujuan"]').value;
            const tanggal = this.querySelector('input[name="tanggal"]').value;
            
            if (asal === tujuan) {
                e.preventDefault();
                alert('Kota asal dan tujuan tidak boleh sama!');
                return false;
            }
            
            if (!tanggal) {
                e.preventDefault();
                alert('Silakan pilih tanggal berangkat!');
                return false;
            }
            
            // Cek apakah tanggal tidak di masa lalu
            const selectedDate = new Date(tanggal);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                e.preventDefault();
                alert('Tanggal berangkat tidak boleh di masa lalu!');
                return false;
            }
            
            showLoading.call(this);
        });
    }
    
    // Auto-set tanggal minimal ke hari ini
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        const today = new Date().toISOString().split('T')[0];
        input.min = today;
        if (!input.value) {
            input.value = today;
        }
    });
    
    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Format currency
function formatCurrency(amount) {
    return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Fitur tambahan untuk flight cards
document.addEventListener('DOMContentLoaded', function() {
    // Animasi hover untuk flight cards
    const flightCards = document.querySelectorAll('.flight-card');
    flightCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.05)';
        });
    });
    
    // Dropdown sorting untuk hasil pencarian
    const dropdownItems = document.querySelectorAll('.dropdown-item');
    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const dropdownToggle = this.closest('.dropdown').querySelector('.dropdown-toggle');
            const sortType = this.textContent;
            dropdownToggle.innerHTML = `Urutkan: ${sortType}`;
            
            // Logic sorting akan diimplementasikan nanti
            console.log(`Sorting by: ${sortType}`);
        });
    });
});