<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 20px;
            backdrop-filter: blur(10px);
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 2.5em;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            background: rgba(255,255,255,0.9);
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .nav a {
            text-decoration: none;
            color: #333;
            padding: 12px 25px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 600;
            background: rgba(255,255,255,0.8);
            border: 2px solid transparent;
        }
        .nav a.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .nav a:hover:not(.active) {
            background: rgba(102, 126, 234, 0.1);
            border-color: #667eea;
            transform: translateY(-2px);
        }
        .main-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 25px;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 2px solid transparent;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        .product-card:hover::before {
            left: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            border-color: #667eea;
        }
        .product-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 1.2em;
        }
        .product-price {
            color: #e74c3c;
            font-weight: 700;
            font-size: 1.3em;
            margin-bottom: 8px;
        }
        .product-stock {
            color: #6c757d;
            font-size: 0.9em;
            background: rgba(108, 117, 125, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
        }
        .stock-low {
            background: #ffeaa7;
            color: #e17055;
        }
        .stock-medium {
            background: #a29bfe;
            color: white;
        }
        .stock-high {
            background: #55efc4;
            color: #00b894;
        }
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .customer-section, .cart-section, .payment-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid transparent;
        }
        .customer-section:hover, .cart-section:hover, .payment-section:hover {
            border-color: #667eea;
        }
        .customer-section h3, .cart-section h3, .payment-section h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .customer-section h3::before {
            content: '👤';
        }
        .cart-section h3::before {
            content: '🛒';
        }
        .payment-section h3::before {
            content: '💳';
        }
        .customer-select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1em;
            background: white;
            transition: border-color 0.3s ease;
        }
        .customer-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .cart-items {
            min-height: 150px;
            max-height: 250px;
            overflow-y: auto;
            padding: 10px;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-name {
            font-weight: 600;
            color: #2c3e50;
        }
        .cart-item-details {
            font-size: 0.9em;
            color: #6c757d;
        }
        .cart-item-price {
            color: #e74c3c;
            font-weight: 600;
        }
        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .quantity-input {
            width: 40px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
        }
        .remove-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 0.8em;
        }
        .empty-cart {
            text-align: center;
            color: #6c757d;
            padding: 30px 20px;
            font-style: italic;
        }
        .empty-cart::before {
            content: '🛒';
            font-size: 3em;
            display: block;
            margin-bottom: 10px;
            opacity: 0.5;
        }
        .cart-total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #eee;
            font-weight: 600;
            font-size: 1.1em;
            color: #2c3e50;
            text-align: right;
        }
        .total-amount {
            color: #e74c3c;
            font-size: 1.2em;
        }
        .pay-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #4cd964, #34c759);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(76, 217, 100, 0.4);
        }
        .pay-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 217, 100, 0.6);
        }
        .pay-button:active {
            transform: translateY(0);
        }
        .pay-button:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2, #667eea);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aplikasi Kasir</h1>
        
        <div class="nav">
            <a href="index.php" class="active">Kasir</a>
            <a href="manajemen-stock.php">Management Stok</a>
            <a href="pelanggan.php">Pelanggan</a>
        </div>

        <div class="main-content">
            <div>
                <div class="products-grid" id="productsGrid">
                    <div class="empty-state">
                        <p>Loading produk...</p>
                    </div>
                </div>
            </div>
            
            <div class="sidebar">
                <div class="customer-section">
                    <h3>Pilih Pelanggan</h3>
                    <select class="customer-select" id="customerSelect">
                        <option value="0">– Pelanggan Umum –</option>
                    </select>
                </div>

                <div class="cart-section">
                    <h3>Keranjang</h3>
                    <div class="cart-items" id="cartItems">
                        <div class="empty-cart">Keranjang kosong.</div>
                    </div>
                    <div class="cart-total" id="cartTotal" style="display: none;">
                        Total: <span class="total-amount">Rp 0</span>
                    </div>
                </div>

                <div class="payment-section">
                    <button class="pay-button" id="payButton" disabled>Bayar Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Struk -->
    <div id="receiptModal" class="modal">
        <div class="modal-content">
            <div id="receiptContent" class="receipt">
                <!-- Struk akan diisi oleh JavaScript -->
            </div>
            <div class="modal-buttons">
                <button class="print-btn" onclick="printReceipt()">🖨️ Print Struk</button>
                <button class="close-btn" onclick="closeReceipt()">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let products = [];
        let customers = [];
        let currentTransaction = null;

        // Format angka ke Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
        }

        // Load produk dari database
        async function loadProducts() {
            try {
                const response = await fetch('api/api.php?action=get_produk');
                const result = await response.json();
                
                if (result.success) {
                    products = result.data;
                    displayProducts();
                } else {
                    console.error('Gagal memuat produk:', result.error);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // Load pelanggan dari database
        async function loadCustomers() {
            try {
                const response = await fetch('api/api.php?action=get_pelanggan');
                const result = await response.json();
                
                if (result.success) {
                    customers = result.data;
                    displayCustomers();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // Tampilkan produk
        function displayProducts() {
            const productsGrid = document.getElementById('productsGrid');
            productsGrid.innerHTML = '';

            if (products.length === 0) {
                productsGrid.innerHTML = '<div class="empty-state"><p>Tidak ada produk. Tambahkan produk di halaman Management Stok.</p></div>';
                return;
            }

            products.forEach(product => {
                const stockClass = getStockClass(product.Stok);
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.onclick = () => addToCart(product);
                productCard.innerHTML = `
                    <h3>${product.NamaProduk}</h3>
                    <div class="product-price">${formatRupiah(product.Harga)}</div>
                    <div class="product-stock ${stockClass}">Stok: ${product.Stok}</div>
                `;
                productsGrid.appendChild(productCard);
            });
        }

        // Tampilkan pelanggan
        function displayCustomers() {
            const customerSelect = document.getElementById('customerSelect');
            customers.forEach(customer => {
                const option = document.createElement('option');
                option.value = customer.PelangganID;
                option.textContent = customer.NamaPelanggan;
                customerSelect.appendChild(option);
            });
        }

        // Klasifikasi stok
        function getStockClass(stock) {
            if (stock === 0) return 'stock-low';
            if (stock < 10) return 'stock-medium';
            return 'stock-high';
        }

        // Tambah ke keranjang
        function addToCart(product) {
            if (product.Stok === 0) {
                alert('Stok produk habis!');
                return;
            }

            const existingItem = cart.find(item => item.ProdukID === product.ProdukID);
            
            if (existingItem) {
                if (existingItem.quantity >= product.Stok) {
                    alert('Stok tidak mencukupi!');
                    return;
                }
                existingItem.quantity++;
                existingItem.subtotal = existingItem.quantity * product.Harga;
            } else {
                cart.push({
                    ProdukID: product.ProdukID,
                    NamaProduk: product.NamaProduk,
                    Harga: product.Harga,
                    quantity: 1,
                    subtotal: product.Harga
                });
            }

            updateCartDisplay();
        }

        // Update tampilan keranjang
        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const totalAmount = document.querySelector('.total-amount');
            const payButton = document.getElementById('payButton');

            if (cart.length === 0) {
                cartItems.innerHTML = '<div class="empty-cart">Keranjang kosong.</div>';
                cartTotal.style.display = 'none';
                payButton.disabled = true;
                return;
            }

            let total = 0;
            cartItems.innerHTML = '';

            cart.forEach((item, index) => {
                total += item.subtotal;
                
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.NamaProduk}</div>
                        <div class="cart-item-details">
                            <span class="cart-item-price">${formatRupiah(item.Harga)}</span> x ${item.quantity}
                        </div>
                    </div>
                    <div class="cart-item-actions">
                        <div class="quantity-control">
                            <button class="quantity-btn" onclick="changeQuantity(${index}, -1)">-</button>
                            <input type="number" class="quantity-input" value="${item.quantity}" min="1" max="${getMaxQuantity(item.ProdukID)}" onchange="updateQuantity(${index}, this.value)">
                            <button class="quantity-btn" onclick="changeQuantity(${index}, 1)">+</button>
                        </div>
                        <button class="remove-btn" onclick="removeFromCart(${index})">Hapus</button>
                    </div>
                `;
                cartItems.appendChild(cartItem);
            });

            totalAmount.textContent = formatRupiah(total);
            cartTotal.style.display = 'block';
            payButton.disabled = false;
        }

        // Dapatkan jumlah maksimum berdasarkan stok
        function getMaxQuantity(produkID) {
            const product = products.find(p => p.ProdukID === produkID);
            return product ? product.Stok : 0;
        }

        // Ubah quantity
        function changeQuantity(index, change) {
            const item = cart[index];
            const newQuantity = item.quantity + change;
            
            if (newQuantity < 1) {
                removeFromCart(index);
                return;
            }

            if (newQuantity > getMaxQuantity(item.ProdukID)) {
                alert('Stok tidak mencukupi!');
                return;
            }

            item.quantity = newQuantity;
            item.subtotal = item.quantity * item.Harga;
            updateCartDisplay();
        }

        // Update quantity dari input
        function updateQuantity(index, value) {
            const quantity = parseInt(value);
            if (isNaN(quantity) || quantity < 1) {
                removeFromCart(index);
                return;
            }

            const item = cart[index];
            if (quantity > getMaxQuantity(item.ProdukID)) {
                alert('Stok tidak mencukupi!');
                item.quantity = 1;
            } else {
                item.quantity = quantity;
            }

            item.subtotal = item.quantity * item.Harga;
            updateCartDisplay();
        }

        // Hapus dari keranjang
        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartDisplay();
        }

        // Proses pembayaran
        async function processPayment() {
            if (cart.length === 0) return;

            const customerSelect = document.getElementById('customerSelect');
            const customerID = customerSelect.value || null;

            const totalHarga = cart.reduce((sum, item) => sum + item.subtotal, 0);

            // Validasi stok sebelum transaksi
            for (const item of cart) {
                const product = products.find(p => p.ProdukID === item.ProdukID);
                if (!product || product.Stok < item.quantity) {
                    alert(`Stok ${product.NamaProduk} tidak mencukupi!`);
                    return;
                }
            }

            const penjualanData = {
                TanggalPenjualan: new Date().toISOString().split('T')[0],
                TotalHarga: totalHarga,
                PelangganID: customerID
            };

            try {
                // Simpan penjualan
                const response = await fetch('api/api.php?action=add_penjualan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(penjualanData)
                });

                const result = await response.json();
                
                if (result.success) {
                    const penjualanID = result.PenjualanID;
                    
                    // Simpan detail penjualan dan update stok
                    let allDetailsSuccess = true;
                    for (const item of cart) {
                        const detailData = {
                            PenjualanID: penjualanID,
                            ProdukID: item.ProdukID,
                            JumlahProduk: item.quantity,
                            Subtotal: item.subtotal
                        };

                        const detailResponse = await fetch('api/api.php?action=add_detail_penjualan', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify(detailData)
                        });

                        const detailResult = await detailResponse.json();
                        if (!detailResult.success) {
                            allDetailsSuccess = false;
                            console.error('Gagal menyimpan detail:', detailResult.error);
                        }
                    }

                    if (allDetailsSuccess) {
                        // Simpan data transaksi untuk struk
                        currentTransaction = {
                            penjualanID: penjualanID,
                            tanggal: new Date().toLocaleString('id-ID'),
                            items: [...cart],
                            total: totalHarga,
                            customer: customerID ? customers.find(c => c.PelangganID == customerID)?.NamaPelanggan : 'Pelanggan Umum'
                        };

                        // Tampilkan struk
                        showReceipt();
                        
                        // Reset keranjang
                        cart = [];
                        updateCartDisplay();
                        
                        // Reload produk untuk update stok
                        loadProducts();
                    } else {
                        alert('Beberapa item gagal diproses. Silakan coba lagi.');
                    }
                } else {
                    alert('Gagal menyimpan transaksi: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses pembayaran');
            }
        }

        // Tampilkan struk
        function showReceipt() {
            if (!currentTransaction) return;

            const receiptContent = document.getElementById('receiptContent');
            const customerName = currentTransaction.customer;
            const tanggal = currentTransaction.tanggal;
            
            let receiptHTML = `
                <div class="receipt-header">
                    <h3>TOKO KASIR PRO</h3>
                    <p>Struk Pembayaran</p>
                    <p>${tanggal}</p>
                    <p>No: ${currentTransaction.penjualanID}</p>
                    <p>Pelanggan: ${customerName}</p>
                </div>
                <div class="receipt-items">
            `;

            currentTransaction.items.forEach(item => {
                receiptHTML += `
                    <div class="receipt-item">
                        <span>${item.NamaProduk} x${item.quantity}</span>
                        <span>${formatRupiah(item.subtotal)}</span>
                    </div>
                `;
            });

            receiptHTML += `
                </div>
                <div class="receipt-total">
                    <span>TOTAL:</span>
                    <span>${formatRupiah(currentTransaction.total)}</span>
                </div>
                <div style="text-align: center; margin-top: 15px; font-size: 0.8em;">
                    <p>Terima kasih atas kunjungan Anda!</p>
                    <p>*** LUNAS ***</p>
                </div>
            `;

            receiptContent.innerHTML = receiptHTML;
            document.getElementById('receiptModal').style.display = 'block';
        }

        // Print struk
        function printReceipt() {
            const receiptContent = document.getElementById('receiptContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Struk Pembayaran</title>
                    <style>
                        body { 
                            font-family: 'Courier New', monospace; 
                            margin: 0; 
                            padding: 20px;
                            font-size: 12px;
                        }
                        .receipt-header { 
                            text-align: center; 
                            margin-bottom: 15px; 
                            border-bottom: 1px solid #000;
                            padding-bottom: 10px;
                        }
                        .receipt-item { 
                            display: flex; 
                            justify-content: space-between; 
                            margin-bottom: 3px;
                        }
                        .receipt-total { 
                            border-top: 2px solid #000; 
                            margin-top: 10px; 
                            padding-top: 10px; 
                            font-weight: bold; 
                            display: flex; 
                            justify-content: space-between;
                        }
                        @media print {
                            body { margin: 0; padding: 10px; }
                        }
                    </style>
                </head>
                <body>
                    ${receiptContent}
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() {
                                window.close();
                            }, 500);
                        }
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }

        // Tutup modal struk
        function closeReceipt() {
            document.getElementById('receiptModal').style.display = 'none';
            currentTransaction = null;
        }

        // Event listeners
        document.getElementById('payButton').addEventListener('click', processPayment);

        // Load data saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            loadCustomers();
        });
        // Proses pembayaran dengan error handling yang lebih baik
async function processPayment() {
    if (cart.length === 0) return;

    const payButton = document.getElementById('payButton');
    const originalText = payButton.textContent;
    
    try {
        // Disable button dan show loading
        payButton.disabled = true;
        payButton.textContent = 'Memproses...';

        const customerSelect = document.getElementById('customerSelect');
        const customerID = customerSelect.value || null;

        const totalHarga = cart.reduce((sum, item) => sum + item.subtotal, 0);

        // Validasi stok sebelum transaksi
        for (const item of cart) {
            const product = products.find(p => p.ProdukID === item.ProdukID);
            if (!product) {
                throw new Error(`Produk tidak ditemukan: ${item.NamaProduk}`);
            }
            if (product.Stok < item.quantity) {
                throw new Error(`Stok ${product.NamaProduk} tidak mencukupi! Stok tersedia: ${product.Stok}, diminta: ${item.quantity}`);
            }
        }

        const penjualanData = {
            TanggalPenjualan: new Date().toISOString().split('T')[0],
            TotalHarga: totalHarga,
            PelangganID: customerID
        };

        console.log('Mengirim data penjualan:', penjualanData);

        // Simpan penjualan
        const response = await fetch('api/api.php?action=add_penjualan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(penjualanData)
        });

        const result = await response.json();
        console.log('Response penjualan:', result);
        
        if (!result.success) {
            throw new Error(result.error || 'Gagal menyimpan penjualan');
        }

        const penjualanID = result.PenjualanID;
        
        // Simpan detail penjualan dan update stok
        const detailPromises = cart.map(async (item) => {
            const detailData = {
                PenjualanID: penjualanID,
                ProdukID: item.ProdukID,
                JumlahProduk: item.quantity,
                Subtotal: item.subtotal
            };

            console.log('Mengirim detail:', detailData);

            const detailResponse = await fetch('api/api.php?action=add_detail_penjualan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(detailData)
            });

            const detailResult = await detailResponse.json();
            console.log('Response detail:', detailResult);
            
            if (!detailResult.success) {
                throw new Error(`Gagal menyimpan ${item.NamaProduk}: ${detailResult.error}`);
            }

            return detailResult;
        });

        // Tunggu semua detail selesai
        await Promise.all(detailPromises);

        // Simpan data transaksi untuk struk
        currentTransaction = {
            penjualanID: penjualanID,
            tanggal: new Date().toLocaleString('id-ID'),
            items: [...cart],
            total: totalHarga,
            customer: customerID ? customers.find(c => c.PelangganID == customerID)?.NamaPelanggan : 'Pelanggan Umum'
        };

        // Tampilkan struk
        showReceipt();
        
        // Reset keranjang
        cart = [];
        updateCartDisplay();
        
        // Reload produk untuk update stok
        await loadProducts();

    } catch (error) {
        console.error('Error dalam proses pembayaran:', error);
        alert('Error: ' + error.message);
    } finally {
        // Reset button state
        payButton.disabled = cart.length === 0;
        payButton.textContent = originalText;
    }
}
    </script>
</body>
</html>