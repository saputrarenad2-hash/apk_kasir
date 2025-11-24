<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan - Aplikasi Kasir</title>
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
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 25px;
        }
        .add-customer {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid transparent;
            height: fit-content;
        }
        .add-customer:hover {
            border-color: #667eea;
        }
        .add-customer h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .add-customer h3::before {
            content: '👤';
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
        .customer-list {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid transparent;
        }
        .customer-list:hover {
            border-color: #667eea;
        }
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .table-header h3 {
            color: #2c3e50;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        .table-header h3::before {
            content: '📋';
        }
        .table-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6c757d;
        }
        .entries-select {
            padding: 8px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: white;
        }
        .customer-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .customer-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .customer-table td {
            padding: 15px;
            border-bottom: 1px solid #f1f3f4;
        }
        .customer-table tr:last-child td {
            border-bottom: none;
        }
        .customer-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .customer-table tr:hover {
            background-color: #e3f2fd;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .btn-edit {
            padding: 8px 16px;
            background: linear-gradient(135deg, #ff9500, #ff8a00);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .btn-delete {
            padding: 8px 16px;
            background: linear-gradient(135deg, #ff3b30, #ff2d55);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        .pagination-info {
            color: #6c757d;
            font-weight: 500;
        }
        .pagination-buttons {
            display: flex;
            gap: 10px;
        }
        .page-button {
            padding: 10px 20px;
            background: rgba(255,255,255,0.8);
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .page-button:hover {
            background: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }
        .customer-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 10px;
        }
        .customer-name {
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aplikasi Kasir</h1>
        
        <div class="nav">
            <a href="index.php">Kasir</a>
            <a href="manajemen-stock.php">Management Stok</a>
            <a href="pelanggan.php" class="active">Pelanggan</a>
        </div>

        <div class="content-grid">
            <div class="add-customer">
                <h3>Tambah Pelanggan Baru</h3>
                <div class="form-grid">
                    <input type="text" id="customerName" placeholder="Nama Pelanggan">
                    <input type="text" id="customerAddress" placeholder="Alamat">
                    <input type="text" id="customerPhone" placeholder="Nomor Telepon">
                </div>
                <button class="add-button" onclick="addCustomer()">Tambah Pelanggan</button>
            </div>
            
            <div class="customer-list">
                <div class="table-header">
                    <h3>Daftar Pelanggan</h3>
                    <div class="table-controls">
                        Show  
                        <select class="entries-select">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                        entries
                    </div>
                </div>
                
                <div id="customersTableContainer">
                    <div class="loading">Memuat data pelanggan...</div>
                </div>
                
                <div class="pagination">
                    <div class="pagination-info" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                    <div class="pagination-buttons">
                        <button class="page-button" onclick="previousPage()">Previous</button>
                        <button class="page-button" onclick="nextPage()">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let customers = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        // Load pelanggan dari database - PERBAIKI PATH
        async function loadCustomers() {
            try {
                showLoading('Memuat data pelanggan...');
                const response = await fetch('api/api.php?action=get_pelanggan');
                const result = await response.json();
                
                if (result.success) {
                    customers = result.data;
                    displayCustomers();
                    updatePagination();
                } else {
                    showError('Gagal memuat pelanggan: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Terjadi kesalahan saat memuat pelanggan: ' + error.message);
            }
        }

        // Tampilkan pelanggan dalam tabel
        function displayCustomers() {
            const container = document.getElementById('customersTableContainer');
            
            if (customers.length === 0) {
                container.innerHTML = '<div class="loading">Tidak ada pelanggan. Tambahkan pelanggan baru.</div>';
                return;
            }

            // Pagination
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedCustomers = customers.slice(startIndex, endIndex);

            let html = `
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Nomor Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            paginatedCustomers.forEach(customer => {
                const initials = getInitials(customer.NamaPelanggan);
                html += `
                    <tr>
                        <td>
                            <div class="customer-name">
                                <div class="customer-avatar">${initials}</div>
                                ${customer.NamaPelanggan}
                            </div>
                        </td>
                        <td>${customer.Alamat}</td>
                        <td>${customer.NomorTelepon}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="editCustomer(${customer.PelangganID})">Edit</button>
                                <button class="btn-delete" onclick="deleteCustomer(${customer.PelangganID})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            html += '</tbody></table>';
            container.innerHTML = html;
        }

        // Tambah pelanggan baru - PERBAIKI PATH
        async function addCustomer() {
            const nameInput = document.getElementById('customerName');
            const addressInput = document.getElementById('customerAddress');
            const phoneInput = document.getElementById('customerPhone');
            
            const name = nameInput.value.trim();
            const address = addressInput.value.trim();
            const phone = phoneInput.value.trim();

            if (!name || !address || !phone) {
                alert('Semua field harus diisi!');
                return;
            }

            const customerData = {
                NamaPelanggan: name,
                Alamat: address,
                NomorTelepon: phone
            };

            try {
                const response = await fetch('api/api.php?action=add_pelanggan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(customerData)
                });

                const result = await response.json();
                
                if (result.success) {
                    // Reset form
                    nameInput.value = '';
                    addressInput.value = '';
                    phoneInput.value = '';
                    
                    alert('Pelanggan berhasil ditambahkan!');
                    loadCustomers(); // Reload daftar pelanggan
                } else {
                    alert('Gagal menambah pelanggan: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menambah pelanggan');
            }
        }

        // Edit pelanggan (placeholder)
        function editCustomer(customerID) {
            alert('Fitur edit pelanggan akan segera tersedia!');
        }

        // Hapus pelanggan (placeholder)
        function deleteCustomer(customerID) {
            if (confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')) {
                alert('Fitur hapus pelanggan akan segera tersedia!');
            }
        }

        // Dapatkan inisial nama
        function getInitials(name) {
            return name.split(' ').map(word => word[0]).join('').toUpperCase().substring(0, 2);
        }

        // Update pagination info
        function updatePagination() {
            const totalItems = customers.length;
            const startItem = totalItems === 0 ? 0 : (currentPage - 1) * itemsPerPage + 1;
            const endItem = Math.min(currentPage * itemsPerPage, totalItems);
            
            document.getElementById('paginationInfo').textContent = 
                `Showing ${startItem} to ${endItem} of ${totalItems} entries`;
        }

        // Previous page
        function previousPage() {
            if (currentPage > 1) {
                currentPage--;
                displayCustomers();
                updatePagination();
            }
        }

        // Next page
        function nextPage() {
            const totalPages = Math.ceil(customers.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                displayCustomers();
                updatePagination();
            }
        }

        // Tampilkan loading
        function showLoading(message) {
            const container = document.getElementById('customersTableContainer');
            container.innerHTML = `<div class="loading">${message}</div>`;
        }

        // Tampilkan error
        function showError(message) {
            const container = document.getElementById('customersTableContainer');
            container.innerHTML = `<div class="loading" style="color: #ff6b6b;">${message}</div>`;
        }

        // Load data saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadCustomers();
        });
    </script>
</body>
</html>