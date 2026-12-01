<?php
// yonetim/users.php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_admin(); // Only admins can access this page

require_once __DIR__ . '/../includes/Database.php';

try {
    $db = new Database();
    $sql = "SELECT id, username, role, created_at FROM users ORDER BY created_at DESC";
    $users = $db->fetchAll($sql);
} catch (Exception $e) {
    $users = [];
    $error_msg = "Kullanıcılar yüklenirken bir hata oluştu veya tablo bulunamadı.";
}

// Prepare CSRF token
require_once __DIR__ . '/../includes/helpers/csrf_helper.php';
$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Kullanıcılar</title>
    <link rel="stylesheet" href="../css/tailwind.css">
    <script>
        const CSRF_TOKEN = '<?php echo htmlspecialchars($csrf_token); ?>';
    </script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
    <div class="text-xl font-bold text-gray-800">Admin Paneli</div>
    <div>
        <a href="index.php" class="text-gray-600 hover:text-gray-900 mr-4 font-semibold transition">Geri Dön</a>
        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded transition">
            Çıkış Yap
        </a>
    </div>
</nav>

<!-- Content -->
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kullanıcı Yönetimi</h1>
        <button onclick="openUserModal('add')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow transition">
            Yeni Kullanıcı Ekle
        </button>
    </div>

    <?php if (isset($error_msg)): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
            <p><?php echo htmlspecialchars($error_msg); ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-x-auto">
        <table class="min-w-full leading-normal" id="usersTable">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Kullanıcı Adı
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Rol
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Tarih
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        İşlemler
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr id="row-user-<?php echo htmlspecialchars($user['id']); ?>">
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap font-medium"><?php echo htmlspecialchars($user['username']); ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <?php if ($user['role'] == 'admin'): ?>
                                    <span class="relative inline-block px-3 py-1 font-semibold text-blue-900 leading-tight">
                                        <span aria-hidden class="absolute inset-0 bg-blue-200 opacity-50 rounded-full"></span>
                                        <span class="relative">Tam Yetkili</span>
                                    </span>
                                <?php else: ?>
                                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                        <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                        <span class="relative">Editör</span>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                                <button onclick="openUserModal('edit', <?php echo htmlspecialchars($user['id']); ?>, '<?php echo htmlspecialchars(addslashes($user['username'])); ?>', '<?php echo htmlspecialchars(addslashes($user['role'])); ?>')" class="text-blue-500 hover:text-blue-800 mx-2 font-semibold">Düzenle</button>
                                <?php if ($user['id'] != $_SESSION['admin_user_id']): ?>
                                <button onclick="deleteUser(<?php echo htmlspecialchars($user['id']); ?>, '<?php echo htmlspecialchars(addslashes($user['username'])); ?>')" class="text-red-500 hover:text-red-800 mx-2 font-semibold">Sil</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="emptyUserRow">
                        <td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-500">
                            Henüz kayıtlı kullanıcı bulunmuyor (Bu durum imkansız olmalı).
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div id="userModal" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeUserModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="userModalTitle">Kullanıcı Ekle</h3>
                        <div class="mt-4">
                            <form id="userForm">
                                <input type="hidden" id="userId" name="id">

                                <div class="mb-4">
                                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Kullanıcı Adı</label>
                                    <input type="text" id="username" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2" id="passwordLabel">Şifre</label>
                                    <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    <p id="passwordHint" class="text-xs text-gray-500 mt-1 hidden">Düzenleme yaparken boş bırakırsanız şifre değişmez.</p>
                                </div>

                                <div class="mb-4">
                                    <label for="role" class="block text-gray-700 text-sm font-bold mb-2">Rol</label>
                                    <select id="role" name="role" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                        <option value="editor">Editör (Sadece Yazı/Kategori Düzenler)</option>
                                        <option value="admin">Admin (Tam Yetki)</option>
                                    </select>
                                </div>

                                <div id="userModalAlert" class="mt-4 hidden p-3 rounded text-sm"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" id="saveUserBtn" onclick="saveUser()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                    Kaydet
                </button>
                <button type="button" onclick="closeUserModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    İptal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentModalMode = 'add'; // 'add' or 'edit'

    function openUserModal(mode, id = null, username = '', role = 'editor') {
        currentModalMode = mode;
        const modal = document.getElementById('userModal');
        const title = document.getElementById('userModalTitle');
        const alertBox = document.getElementById('userModalAlert');

        document.getElementById('userId').value = id || '';
        document.getElementById('username').value = username;
        document.getElementById('role').value = role;

        const passwordInput = document.getElementById('password');
        const passwordLabel = document.getElementById('passwordLabel');
        const passwordHint = document.getElementById('passwordHint');

        passwordInput.value = '';
        alertBox.className = 'mt-4 hidden p-3 rounded text-sm';

        if (mode === 'add') {
            title.textContent = 'Yeni Kullanıcı Ekle';
            passwordInput.required = true;
            passwordHint.classList.add('hidden');
            passwordLabel.textContent = 'Şifre *';
        } else {
            title.textContent = 'Kullanıcı Düzenle';
            passwordInput.required = false;
            passwordHint.classList.remove('hidden');
            passwordLabel.textContent = 'Yeni Şifre (Değiştirmek için)';
        }

        modal.classList.remove('hidden');
    }

    function closeUserModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    async function saveUser() {
        const id = document.getElementById('userId').value;
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        const role = document.getElementById('role').value;

        const alertBox = document.getElementById('userModalAlert');
        const btn = document.getElementById('saveUserBtn');

        if (!username) {
            showAlert('Lütfen kullanıcı adı girin.', 'error');
            return;
        }

        if (currentModalMode === 'add' && !password) {
            showAlert('Lütfen şifre girin.', 'error');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Kaydediliyor...';

        const payload = {
            action: currentModalMode === 'add' ? 'add' : 'update',
            csrf_token: CSRF_TOKEN,
            username: username,
            role: role
        };

        if (id) payload.id = id;
        if (password) payload.password = password; // Send only if filled

        try {
            const response = await fetch('user-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (data.success) {
                showAlert(data.message, 'success');
                setTimeout(() => {
                    location.reload(); // Reload to see updated roles/dates easily
                }, 1000);
            } else {
                showAlert(data.message || 'Bir hata oluştu.', 'error');
                btn.disabled = false;
                btn.textContent = 'Kaydet';
            }
        } catch (error) {
            showAlert('Bağlantı hatası oluştu.', 'error');
            btn.disabled = false;
            btn.textContent = 'Kaydet';
        }
    }

    async function deleteUser(id, name) {
        if (!confirm(`'${name}' adlı kullanıcıyı silmek istediğinize emin misiniz?`)) {
            return;
        }

        try {
            const response = await fetch('user-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'delete',
                    id: id,
                    csrf_token: CSRF_TOKEN
                })
            });

            const data = await response.json();

            if (data.success) {
                const row = document.getElementById(`row-user-${id}`);
                if (row) row.remove();

                // If no rows left, show empty message
                const tbody = document.querySelector('#usersTable tbody');
                if (tbody.children.length === 0) {
                     tbody.innerHTML = `<tr id="emptyUserRow"><td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-500">Henüz kayıtlı kullanıcı bulunmuyor.</td></tr>`;
                }
            } else {
                alert(data.message || 'Silme işlemi başarısız.');
            }
        } catch (error) {
            alert('Silme işlemi sırasında bir bağlantı hatası oluştu.');
        }
    }

    function showAlert(message, type) {
        const alertBox = document.getElementById('userModalAlert');
        alertBox.textContent = message;
        alertBox.className = `mt-4 p-3 rounded text-sm ${type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`;
        alertBox.classList.remove('hidden');
    }
</script>
</body>
</html>