const menu = document.querySelector('#mobile-menu');
const menuLinks = document.querySelector('#nav-menu');

menu.addEventListener('click', function() {
    menu.classList.toggle('is-active'); // ປ່ຽນຮູບປຸ່ມເປັນ X
    menuLinks.classList.toggle('active'); // ສະແດງເມນູລົງມາ
});

// 1. ຟັງຊັນສຳລັບອັບເດດຕົວເລກໃນກະຕ່າທຸກຄັ້ງທີ່ໂຫຼດໜ້າ
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const badge = document.getElementById('cart-count');
}

// 2. ຟັງຊັນກົດສັ່ງຊື້
function addToCart(name, price, image) {
    // ສ້າງ Object ສິນຄ້າ
    const product = { name, price, image };

    // ດຶງຂໍ້ມູນເກົ່າໃນ localStorage (ຖ້າມີ)
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // ເພີ່ມສິນຄ້າໃໝ່ເຂົ້າໄປ
    cart.push(product);
    
    // ບັນທຶກລົງ localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // ອັບເດດຕົວເລກ
    updateCartBadge();

    // ເດັ້ງໄປໜ້າກະຕ່າ
    window.location.href = 'cart.php';
}

// ເອີ້ນໃຊ້ຕອນໂຫຼດໜ້າ
window.onload = updateCartBadge;