<?php
// Shared rich-text editor loader for admin pages.
// Switched from CKEditor 5 (trial license) to Quill 2.x (BSD-licensed, free).
// Initializes Quill on a div mirror of the #content textarea and syncs HTML
// back to the textarea on form submit so existing PHP handlers keep working.
?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    #editor-container { min-height: 400px; background: #fff; }
    .ql-editor { min-height: 400px; font-size: 1rem; line-height: 1.6; }
    .ql-toolbar.ql-snow, .ql-container.ql-snow { border-color: #e5e7eb; }
    .ql-toolbar.ql-snow { border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; }
    .ql-container.ql-snow { border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; }
</style>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
(function () {
    const textarea = document.querySelector('#content');
    if (!textarea) return;

    // Hide the original textarea and mount a Quill editor in its place.
    textarea.style.display = 'none';
    const container = document.createElement('div');
    container.id = 'editor-container';
    container.innerHTML = textarea.value || '';
    textarea.parentNode.insertBefore(container, textarea);

    const toolbarOptions = [
        [{ 'header': [1, 2, 3, 4, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'font': [] }, { 'size': ['small', false, 'large', 'huge'] }],
        [{ 'align': [] }],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        [{ 'indent': '-1' }, { 'indent': '+1' }],
        ['blockquote', 'code-block'],
        ['link', 'image', 'video'],
        ['clean']
    ];

    const quill = new Quill(container, {
        theme: 'snow',
        modules: {
            toolbar: {
                container: toolbarOptions,
                handlers: {
                    image: imageHandler
                }
            }
        },
        placeholder: 'İçeriği buraya yazın...'
    });

    // Custom image handler: upload to upload_image.php and insert returned URL.
    function imageHandler() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.click();

        input.onchange = async () => {
            const file = input.files && input.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('upload', file);

            try {
                const res = await fetch('upload_image.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                const data = await res.json();
                if (data && data.url) {
                    const range = quill.getSelection(true);
                    quill.insertEmbed(range.index, 'image', data.url, Quill.sources.USER);
                    quill.setSelection(range.index + 1, Quill.sources.SILENT);
                } else {
                    const msg = (data && data.error && data.error.message) ? data.error.message : 'Görsel yüklenemedi.';
                    alert(msg);
                }
            } catch (err) {
                console.error(err);
                alert('Görsel yüklenirken bir hata oluştu.');
            }
        };
    }

    // Sync Quill HTML back to the textarea before form submit.
    const form = textarea.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            textarea.value = quill.root.innerHTML;
        });
    }
})();
</script>
