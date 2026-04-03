<!-- Confirmation Modal -->
<div id="confirm-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-99999 flex items-center justify-center">
    <div class="bg-white dark:bg-boxdark rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold mb-4 text-black dark:text-white" id="modal-title">Konfirmasi</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-6" id="modal-message"></p>
        <div class="flex justify-end gap-4">
            <button onclick="closeModal()" class="rounded bg-gray-200 dark:bg-gray-700 px-6 py-2 font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600">
                Batal
            </button>
            <button id="modal-confirm-btn" class="rounded bg-red-500 px-6 py-2 font-medium text-white hover:bg-red-600">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
function showConfirmModal(title, message, onConfirm) {
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-message').textContent = message;
    document.getElementById('confirm-modal').classList.remove('hidden');

    document.getElementById('modal-confirm-btn').onclick = () => {
        closeModal();
        onConfirm();
    };
}

function closeModal() {
    document.getElementById('confirm-modal').classList.add('hidden');
}

function confirmDelete(url) {
    showConfirmModal(
        'Hapus Data',
        'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
        () => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    );
}

function confirmSubmit(formId, title = 'Submit Data', message = 'Apakah Anda yakin ingin submit data ini?') {
    showConfirmModal(
        title,
        message,
        () => {
            document.getElementById(formId).submit();
        }
    );
}
</script>
