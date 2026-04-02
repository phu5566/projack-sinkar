document.querySelectorAll('input[name="product_color"]').forEach(input => {
    input.addEventListener('change', function() {
        document.querySelector('#selectedColorName span').innerText = this.value;
    });
});

// ຕົວຢ່າງການດຶງຂໍ້ມູນມາໂຊໃນໜ້າ cart.php
const cart = JSON.parse(localStorage.getItem('cart')) || [];
if (cart.length > 0) {
    const lastItem = cart[cart.length - 1]; // ດຶງສິນຄ້າລ່າສຸດທີ່ເພີ່ມ
    document.getElementById('cartProductName').innerText = lastItem.name;
    document.getElementById('cartProductPrice').innerText = lastItem.price.toLocaleString();
    document.getElementById('cartProductImg').src = lastItem.image;
}

document.getElementById('checkoutBtn').addEventListener('click', function() {
    // 1. ກວດສອບຂໍ້ມູນໃນ LocalStorage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (cart.length > 0) {
        // 2. ຖ້າມີສິນຄ້າ ໃຫ້ເດັ້ງໄປໜ້າ checkout.php
        window.location.href = 'checkout.php';
    } else {
        // 3. ຖ້າບໍ່ມີສິນຄ້າ ໃຫ້ແຈ້ງເຕືອນ
        alert('ກະລຸນາເລືອກສິນຄ້າລົງກະຕ່າກ່ອນ!');
        window.location.href = 'index.php'; // ສົ່ງກັບໄປໜ້າຫຼັກເພື່ອເລືອກສິນຄ້າ
    }
});