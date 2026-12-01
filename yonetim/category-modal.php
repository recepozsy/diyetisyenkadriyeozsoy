<!-- Category Management Modal -->
<div id="categoryModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm overflow-y-auto w-full h-full flex items-center justify-center p-4">
    <div class="relative w-full max-w-4xl bg-white rounded-2xl shadow-2xl border border-slate-200" style="max-height: 90vh; display: flex; flex-direction: column;">
        <div class="flex items-center justify-between p-5 border-b border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 rounded-t-2xl">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-300">İçerik Yönetimi</p>
                    <h3 class="text-xl font-semibold text-white">Kategoriler</h3>
                </div>
            </div>
            <button type="button" onclick="closeCategoryModal()" class="text-slate-200 bg-white/5 hover:bg-white/10 hover:text-white rounded-lg text-sm w-9 h-9 inline-flex justify-center items-center transition">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Kapat</span>
            </button>
        </div>

        <div id="categoryAlert" class="hidden p-4 mx-5 mt-5 text-sm rounded-xl" role="alert"></div>

        <div class="p-5 overflow-y-auto" style="flex: 1;">
            <div class="grid gap-5 md:grid-cols-[1.1fr_1.5fr]">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-3">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Yeni Kategori</p>
                        <h4 class="mt-1 text-lg font-semibold text-slate-800">Kategori ekle</h4>
                    </div>
                    <form id="addCategoryForm" class="space-y-3" onsubmit="event.preventDefault(); addCategory();">
                        <div class="flex gap-2">
                            <input type="number" id="newCategoryIndex" min="0" placeholder="Sıra" title="Menüde gösterim sırası (küçük önce)" class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-20 p-2.5">
                            <input type="text" id="newCategoryName" required placeholder="Yeni kategori adı" class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        </div>
                        <div class="space-y-3">
                            <input type="text" id="newMetaTitle" maxlength="255" placeholder="Meta başlık (opsiyonel)" class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <textarea id="newMetaDescription" rows="3" maxlength="300" placeholder="Meta açıklama (opsiyonel)" class="bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-xl text-sm px-5 py-2.5 text-center transition">
                            Kategori Ekle
                        </button>
                    </form>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Mevcut Listesi</p>
                            <h4 class="mt-1 text-lg font-semibold text-slate-800">Kategoriler</h4>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1">Live</span>
                    </div>
                    <ul id="categoryList" class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
                        <li class="py-3 text-center text-sm text-slate-500">Yükleniyor...</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Variables to track state
    let categoriesList = [];

    // Open Modal Function
    function openCategoryModal() {
        document.getElementById('categoryModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        fetchCategories();
    }

    // Close Modal Function
    function closeCategoryModal() {
        document.getElementById('categoryModal').classList.add('hidden');
        document.body.style.overflow = '';
        hideAlert();
        updateMainSelect(); // Refresh the select box when closing
    }

    // Show Alert
    function showAlert(message, type = 'success') {
        const alertBox = document.getElementById('categoryAlert');
        alertBox.textContent = message;
        alertBox.classList.remove('hidden', 'bg-red-100', 'text-red-800', 'bg-green-100', 'text-green-800');

        if (type === 'error') {
            alertBox.classList.add('bg-red-100', 'text-red-800');
        } else {
            alertBox.classList.add('bg-green-100', 'text-green-800');
        }

        // Auto hide after 4 seconds
        setTimeout(hideAlert, 4000);
    }

    // Hide Alert
    function hideAlert() {
        document.getElementById('categoryAlert').classList.add('hidden');
    }

    // Fetch and Display Categories
    async function fetchCategories() {
        const listEl = document.getElementById('categoryList');
        try {
            const response = await fetch('category-api.php?action=list');
            const result = await response.json();

            if (result.success) {
                categoriesList = result.data;
                renderCategoryList();
            } else {
                listEl.innerHTML = `<li class="py-2 text-center text-red-500 text-sm">Hata: ${result.message}</li>`;
            }
        } catch (error) {
            listEl.innerHTML = `<li class="py-2 text-center text-red-500 text-sm">Veri yüklenemedi.</li>`;
        }
    }

    // Render List to DOM
    function renderCategoryList() {
        const listEl = document.getElementById('categoryList');

        if (categoriesList.length === 0) {
            listEl.innerHTML = `<li class="py-2 text-center text-gray-500 text-sm">Kategori bulunamadı.</li>`;
            return;
        }

        listEl.innerHTML = '';
        categoriesList.forEach(cat => {
            const li = document.createElement('li');
            li.className = 'rounded-2xl border border-slate-200 bg-white p-3 shadow-sm';
            li.innerHTML = `
                <div class="flex justify-between items-start gap-3">
                    <div class="flex-1 min-w-0" id="cat-display-${cat.id}">
                        <div class="flex items-center mb-2">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mr-2">${cat.category_index ?? 0}</span>
                            <span class="text-sm font-semibold text-slate-800 truncate">${escapeHtml(cat.category_name)}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 space-y-1">
                            <div><span class="font-medium text-slate-700">Meta:</span> ${escapeHtml(cat.meta_title || cat.category_name)}</div>
                            <div class="line-clamp-2">${escapeHtml((cat.meta_description || '').substring(0, 90) + ((cat.meta_description || '').length > 90 ? '...' : ''))}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" onclick="startEdit(${cat.id})" id="btn-edit-${cat.id}" class="bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-medium px-3 py-1 rounded">Düzenle</button>
                        <button type="button" onclick="deleteCategory(${cat.id})" id="btn-delete-${cat.id}" class="text-red-600 hover:text-red-800 text-sm font-medium border-l border-slate-200 pl-2">Sil</button>
                    </div>
                </div>
                <div class="hidden mt-3" id="cat-edit-${cat.id}">
                    <div class="space-y-2">
                        <div class="flex gap-2">
                            <input type="number" id="cat-index-${cat.id}" value="${cat.category_index ?? 0}" min="0" title="Sıra numarası" class="bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-16 p-1.5">
                            <input type="text" id="cat-input-${cat.id}" value="${escapeHtml(cat.category_name)}" class="bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full p-1.5">
                        </div>
                        <input type="text" id="cat-meta-title-${cat.id}" value="${escapeHtml(cat.meta_title || cat.category_name)}" maxlength="255" placeholder="Meta başlık" class="bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full p-1.5">
                        <textarea id="cat-meta-description-${cat.id}" rows="2" maxlength="300" placeholder="Meta açıklama" class="bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full p-1.5 resize-none">${escapeHtml(cat.meta_description || '')}</textarea>
                        <div class="mt-3 flex justify-end gap-2">
                            <button type="button" onclick="saveEdit(${cat.id})" id="btn-save-${cat.id}" class="hidden bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded">Kaydet</button>
                            <button type="button" onclick="cancelEdit(${cat.id}, '${escapeHtml(cat.category_name.replace(/'/g, "\\'"))}', '${escapeHtml((cat.meta_title || '').replace(/'/g, "\\'"))}', '${escapeHtml((cat.meta_description || '').replace(/'/g, "\\'"))}')" id="btn-cancel-${cat.id}" class="hidden bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-medium px-4 py-2 rounded">İptal</button>
                        </div>
                    </div>
                </div>
            `;
            listEl.appendChild(li);
        });
    }

    // Add Category
    async function addCategory() {
        const input = document.getElementById('newCategoryName');
        const indexInput = document.getElementById('newCategoryIndex');
        const metaTitleInput = document.getElementById('newMetaTitle');
        const metaDescriptionInput = document.getElementById('newMetaDescription');
        const categoryName = input.value.trim();
        const categoryIndex = parseInt(indexInput.value) || 0;
        const metaTitle = metaTitleInput.value.trim();
        const metaDescription = metaDescriptionInput.value.trim();

        if (!categoryName) return;

        try {
            const response = await fetch('category-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'add', category_name: categoryName, category_index: categoryIndex, meta_title: metaTitle, meta_description: metaDescription })
            });
            const result = await response.json();

            if (result.success) {
                showAlert(result.message, 'success');
                input.value = '';
                indexInput.value = '';
                metaTitleInput.value = '';
                metaDescriptionInput.value = '';
                fetchCategories(); // refresh list
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            showAlert('Sunucu ile bağlantı hatası.', 'error');
        }
    }

    // Toggle Edit Mode
    function startEdit(id) {
        document.getElementById(`cat-display-${id}`).classList.add('hidden');
        document.getElementById(`cat-edit-${id}`).classList.remove('hidden');
        document.getElementById(`btn-edit-${id}`).classList.add('hidden');
        document.getElementById(`btn-delete-${id}`).classList.add('hidden');
        document.getElementById(`btn-save-${id}`).classList.remove('hidden');
        document.getElementById(`btn-cancel-${id}`).classList.remove('hidden');
        document.getElementById(`cat-input-${id}`).focus();
    }

    function cancelEdit(id, originalName, originalMetaTitle, originalMetaDescription) {
        document.getElementById(`cat-display-${id}`).classList.remove('hidden');
        document.getElementById(`cat-edit-${id}`).classList.add('hidden');
        document.getElementById(`btn-edit-${id}`).classList.remove('hidden');
        document.getElementById(`btn-delete-${id}`).classList.remove('hidden');
        document.getElementById(`btn-save-${id}`).classList.add('hidden');
        document.getElementById(`btn-cancel-${id}`).classList.add('hidden');
        document.getElementById(`cat-input-${id}`).value = originalName;
        document.getElementById(`cat-meta-title-${id}`).value = originalMetaTitle || originalName;
        document.getElementById(`cat-meta-description-${id}`).value = originalMetaDescription || '';
    }

    // Save Edited Category
    async function saveEdit(id) {
        const newName = document.getElementById(`cat-input-${id}`).value.trim();
        const newIndex = parseInt(document.getElementById(`cat-index-${id}`).value) || 0;
        const newMetaTitle = document.getElementById(`cat-meta-title-${id}`).value.trim();
        const newMetaDescription = document.getElementById(`cat-meta-description-${id}`).value.trim();

        if (!newName) {
            showAlert('Kategori adı boş olamaz.', 'error');
            return;
        }

        try {
            const response = await fetch('category-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update', id: id, category_name: newName, category_index: newIndex, meta_title: newMetaTitle, meta_description: newMetaDescription })
            });
            const result = await response.json();

            if (result.success) {
                showAlert(result.message, 'success');
                fetchCategories(); // refresh list to get updated states
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            showAlert('Sunucu ile bağlantı hatası.', 'error');
        }
    }

    // Delete Category
    async function deleteCategory(id) {
        if (!confirm('Bu kategoriyi silmek istediğinize emin misiniz?')) {
            return;
        }

        try {
            const response = await fetch('category-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete', id: id })
            });
            const result = await response.json();

            if (result.success) {
                showAlert(result.message, 'success');
                fetchCategories();
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            showAlert('Sunucu ile bağlantı hatası.', 'error');
        }
    }

    // Update the main page <select> with current categories
    function updateMainSelect() {
        const select = document.getElementById('category_id');
        if (!select) return;

        const currentValue = select.value;
        select.innerHTML = '<option value="0">Kategori Seçin...</option>';

        categoriesList.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.id;
            option.textContent = cat.category_name;
            if (cat.id == currentValue) {
                option.selected = true;
            }
            select.appendChild(option);
        });
    }

    // Utility to prevent XSS in rendering
    function escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe
             .replace(/&/g, "&amp;")
             .replace(/</g, "&lt;")
             .replace(/>/g, "&gt;")
             .replace(/"/g, "&quot;")
             .replace(/'/g, "&#039;");
    }

    // Initial fetch to ensure categoriesList is populated (useful if user opens/closes quickly)
    // Actually, we do it in openCategoryModal to ensure fresh data. We can skip it here.

    // Close modal on outside click
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('categoryModal');
        if (event.target === modal) {
            closeCategoryModal();
        }
    });
</script>