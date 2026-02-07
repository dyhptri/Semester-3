

// Data storage in memory
let dataList = [
    { id: 1, nama: 'John Doe', email: 'john@email.com', telepon: '081234567890', jabatan: 'Manager' },
    { id: 2, nama: 'Jane Smith', email: 'jane@email.com', telepon: '081234567891', jabatan: 'Developer' },
    { id: 3, nama: 'Bob Johnson', email: 'bob@email.com', telepon: '081234567892', jabatan: 'Designer' }
];
let editingId = null;
let nextId = 4;

// Toggle Sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Show Section (placeholder untuk navigasi)
function showSection(section) {
    const menuItems = document.querySelectorAll('.sidebar-menu li');
    menuItems.forEach(item => item.classList.remove('active'));
    event.target.classList.add('active');

    // Close sidebar on mobile after selection
    if (window.innerWidth <= 768) {
        toggleSidebar();
    }
}

// Render Table
function renderTable() {
    const tableBody = document.getElementById('dataTable');
    tableBody.innerHTML = '';

    dataList.forEach((item, index) => {
        const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.nama}</td>
                        <td>${item.email}</td>
                        <td>${item.telepon}</td>
                        <td>${item.jabatan}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editData(${item.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteData(${item.id})">Hapus</button>
                        </td>
                    </tr>
                `;
        tableBody.innerHTML += row;
    });
}

// Form Submit
document.getElementById('dataForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const data = {
        id: editingId || nextId++,
        nama: document.getElementById('nama').value,
        email: document.getElementById('email').value,
        telepon: document.getElementById('telepon').value,
        jabatan: document.getElementById('jabatan').value
    };

    if (editingId) {
        // Update data
        const index = dataList.findIndex(item => item.id === editingId);
        dataList[index] = data;
        editingId = null;
    } else {
        // Add new data
        dataList.push(data);
    }

    this.reset();
    document.getElementById('submitBtn').textContent = 'Simpan Data';
    document.getElementById('cancelBtn').style.display = 'none';
    renderTable();
});

// Edit Data
function editData(id) {
    const data = dataList.find(item => item.id === id);
    if (data) {
        document.getElementById('nama').value = data.nama;
        document.getElementById('email').value = data.email;
        document.getElementById('telepon').value = data.telepon;
        document.getElementById('jabatan').value = data.jabatan;

        editingId = id;
        document.getElementById('submitBtn').textContent = 'Update Data';
        document.getElementById('cancelBtn').style.display = 'inline-block';

        // Scroll to form
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

// Cancel Edit
function cancelEdit() {
    editingId = null;
    document.getElementById('dataForm').reset();
    document.getElementById('submitBtn').textContent = 'Simpan Data';
    document.getElementById('cancelBtn').style.display = 'none';
}

// Delete Data
function deleteData(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        dataList = dataList.filter(item => item.id !== id);
        renderTable();
    }
}

// Initial render
renderTable();
