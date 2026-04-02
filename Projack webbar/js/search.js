const searchInput = document.getElementById('searchInput');
const suggestionsBox = document.getElementById('searchSuggestions');

// ທົດສອບການພິມຄົ້ນຫາ
searchInput.addEventListener('input', function() {
    const value = this.value.trim();
    
    if (value.length > 0) {
        // ໃນອະນາຄົດເຮົາຈະໃຊ້ fetch() ດຶງຂໍ້ມູນຈາກ MySQL ມາໂຊບ່ອນນີ້
        suggestionsBox.style.display = 'block';
        suggestionsBox.innerHTML = `
            <div style="padding: 15px; border-bottom: 1px solid #eee; cursor: pointer;">
                <i class="fa fa-history" style="color: #ccc; margin-right: 10px;"></i> ຄົ້ນຫາ "${value}" ໃນໝວດໝູ່ສິນຄ້າ...
            </div>
        `;
    } else {
        suggestionsBox.style.display = 'none';
    }
});

// ປິດ Suggestions ເມື່ອກົດບ່ອນອື່ນ
document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target)) {
        suggestionsBox.style.display = 'none';
    }
});

// ອ້າງອີງຫາ Input ຄົ້ນຫາ (ຈາກຟາຍ search.js ທີ່ເຮົາເຮັດກ່ອນໜ້ານີ້)
const productCards = document.querySelectorAll('.product-card');

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase(); // ຂໍ້ຄວາມທີ່ເຮົາພິມ

    productCards.forEach(card => {
        const productName = card.getAttribute('data-name').toLowerCase();
        
        // ຖ້າຊື່ສິນຄ້າມີຂໍ້ຄວາມທີ່ຄົ້ນຫາ ໃຫ້ສະແດງ, ຖ້າບໍ່ມີໃຫ້ເຊື່ອງ
        if (productName.includes(filter)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});

// ຕົວຢ່າງໃນໜ້າສິນຄ້າ
function goToCart(name, price, img) {
    // ເກັບຂໍ້ມູນລົງ Session ຫຼື URL (ໃນທີ່ນີ້ຂໍໃຊ້ URL ຕົວຢ່າງ)
    window.location.href = `cart.php?name=${name}&price=${price}&img=${img}`;
}