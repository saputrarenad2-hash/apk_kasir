<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Stok - Aplikasi Kasir</title>
    <style>
        /* CSS sama seperti sebelumnya, tetap dipertahankan */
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
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 25px;
        }
        .add-product {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid transparent;
            height: fit-content;
        }
        .add-product:hover {
            border-color: #667eea;
        }
        .add-product h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .add-product h3::before {
            content: '➕';
        }
        .form-grid {
            display: grid;
            gap: 15px;
            margin-bottom: 20px;
        }
        .form-grid input {
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1em;
            transition: border-color 0.3s ease;
            background: white;
        }
        .form-grid input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .add-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #4cd964, #34c759);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .add-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 217, 100, 0.4);
        }
        .product-list {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid transparent;
        }
        .product-list:hover {
            border-color: #667eea;
        }
        .product-list h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .product-list h3::before {
            content: '📦';
        }
        .product-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        .product-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .product-table td {
            padding: 15px;
            border-bottom: 1px solid #f1f3f4;
        }
        .product-table tr:last-child td {
            border-bottom: none;
        }
        .product-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .product-table tr:hover {
            background-color: #e3f2fd;
        }
        .stock-input {
            width: 80px;
            padding: 8px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            text-align: center;
            transition: border-color 0.3s ease;
        }
        .stock-input:focus {
            outline: none;
            border-color: #667eea;
        }
        .action-button {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(102, 126, 234, 0.4);
        }
        .stock-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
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
        .loading {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aplikasi Kasir</h1>
        
        <div class="nav">
            <a href="index.php">Kasir</a>
            <a href="manajemen-stock.php" class="active">Management Stok</a>
            <a href="pelanggan.php">Pelanggan</a>
        </div>

        <div class="content-grid">
            <div class="add-product">
                <h3>Tambah Produk Baru</h3>
                <div class="form-grid">
                    <input type="text" id="productName" placeholder="Nama Produk">
                    <input type="number" id="productPrice" placeholder="Harga (Rp)">
                    <input type="number" id="productStock" placeholder="Stok">
                </div>
                <button class="add-button" onclick="addProduct()">Tambah Produk</button>
            </div>

            <div class="product-list">
                <h3>Daftar Produk</h3>
                <div id="productsTableContainer">
                    <div class="loading">Memuat data produk...</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let products = [];

        // Format angka ke Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
        }

        // Load produk dari database
        async function loadProducts() {
            try {
                showLoading('Memuat data produk...');
                const response = await fetch('api/api.php?action=get_produk');
                const result = await response.json();
                
                if (result.success) {
                    products = result.data;
                    displayProducts();
                } else {
                    showError('Gagal memuat produk: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Terjadi kesalahan saat memuat produk: ' + error.message);
            }
        }

        // Tampilkan produk dalam tabel
        function displayProducts() {
            const container = document.getElementById('productsTableContainer');
            
            if (products.length === 0) {
                container.innerHTML = '<div class="loading">Tidak ada produk. Tambahkan produk baru.</div>';
                return;
            }

            let html = `
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok Saat ini</th>
                            <th>Ubah Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            products.forEach(product => {
                const stockClass = getStockClass(product.Stok);
                html += `
                    <tr>
                        <td>${product.NamaProduk}</td>
                        <td class="product-price">${formatRupiah(product.Harga)}</td>
                        <td><span class="stock-badge ${stockClass}">${product.Stok}</span></td>
                        <td>
                            <input type="number" 
                                   class="stock-input" 
                                   value="${product.Stok}" 
                                   min="0"
                                   id="stock-${product.ProdukID}">
                        </td>
                        <td>
                            <button class="action-button" onclick="updateStock(${product.ProdukID})">
                                Simpan
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += '</tbody></table>';
            container.innerHTML = html;
        }

        // Tambah produk baru
        async function addProduct() {
            const nameInput = document.getElementById('productName');
            const priceInput = document.getElementById('productPrice');
            const stockInput = document.getElementById('productStock');
            
            const name = nameInput.value.trim();
            const price = priceInput.value;
            const stock = stockInput.value;

            // Validasi client-side
            if (!name) {
                alert('Nama produk harus diisi!');
                nameInput.focus();
                return;
            }

            if (!price || parseFloat(price) <= 0) {
                alert('Harga harus lebih dari 0!');
                priceInput.focus();
                return;
            }

            if (!stock || parseInt(stock) < 0) {
                alert('Stok tidak boleh negatif!');
                stockInput.focus();
                return;
            }

            const productData = {
                NamaProduk: name,
                Harga: parseFloat(price),
                Stok: parseInt(stock)
            };

            console.log('Mengirim data:', productData);

            try {
                showLoading('Menambah produk...');
                
                const response = await fetch('api/api.php?action=add_produk', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(productData)
                });

                const result = await response.json();
                console.log('Response dari server:', result);
                
                if (result.success) {
                    // Reset form
                    nameInput.value = '';
                    priceInput.value = '';
                    stockInput.value = '';
                    
                    alert('Produk berhasil ditambahkan!');
                    loadProducts(); // Reload daftar produk
                } else {
                    alert('Gagal menambah produk: ' + (result.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menambah produk: ' + error.message);
            }
        }

        // Update stok produk
        async function updateStock(productID) {
            const stockInput = document.getElementById(`stock-${productID}`);
            const newStock = parseInt(stockInput.value);

            if (isNaN(newStock) || newStock < 0) {
                alert('Stok harus berupa angka positif!');
                stockInput.focus();
                return;
            }

            try {
                const product = products.find(p => p.ProdukID === productID);
                if (!product) {
                    alert('Produk tidak ditemukan!');
                    return;
                }

                const updateData = {
                    ProdukID: productID,
                    NamaProduk: product.NamaProduk,
                    Harga: product.Harga,
                    Stok: newStock
                };

                const response = await fetch('api/api.php?action=update_produk', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(updateData)
                });

                const result = await response.json();
                
                if (result.success) {
                    alert('Stok berhasil diperbarui!');
                    loadProducts(); // Reload daftar produk
                } else {
                    alert('Gagal memperbarui stok: ' + (result.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memperbarui stok: ' + error.message);
            }
        }

        // Klasifikasi stok
        function getStockClass(stock) {
            if (stock === 0) return 'stock-low';
            if (stock < 10) return 'stock-medium';
            return 'stock-high';
        }

        // Tampilkan loading
        function showLoading(message) {
            const container = document.getElementById('productsTableContainer');
            container.innerHTML = `<div class="loading">${message}</div>`;
        }

        // Tampilkan error
        function showError(message) {
            const container = document.getElementById('productsTableContainer');
            container.innerHTML = `<div class="loading" style="color: #ff6b6b;">${message}</div>`;
        }

        // Load data saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
        });
    </script>
</body>
</html>