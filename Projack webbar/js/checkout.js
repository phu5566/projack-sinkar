// ດຶງຂໍ້ມູນຈາກ LocalStorage ມາສະແດງ
const cart = JSON.parse(localStorage.getItem('cart')) || [];
if (cart.length > 0) {
    const item = cart[cart.length - 1]; // ເອົາສິນຄ້າລ່າສຸດ
    document.getElementById('order-summary').innerHTML = `
        <img src="${item.image}" style="width:80px; border-radius:10px;">
        <div>
            <h4>${item.name}</h4>
            <p style="color:#FF4500; font-weight:bold;">${item.price.toLocaleString()} KIP</p>
        </div>
    `;
    // ໃສ່ຄ່າລົງໃນ Hidden Input ເພື່ອສົ່ງໄປ PHP
    document.getElementById('input_pname').value = item.name;
    document.getElementById('input_pprice').value = item.price;
}

// ຕັ້ງວັນທີປັດຈຸບັນອັດຕະໂນມັດ
document.getElementById('currentDate').valueAsDate = new Date();

function displayFileName(input) {
    const fileName = input.files[0].name;
    const textSpan = document.getElementById('fileName');
    textSpan.innerText = "ເລືອກແລ້ວ: " + fileName;
    textSpan.style.color = "#FF4500";
    textSpan.style.fontWeight = "bold";
}