import './bootstrap';
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import focus from '@alpinejs/focus';
import intersect from '@alpinejs/intersect';

// Initialize Alpine
window.Alpine = Alpine;
Alpine.plugin(persist);
Alpine.plugin(focus);
Alpine.plugin(intersect);
Alpine.start();

// Livewire hooks
document.addEventListener('livewire:init', () => {
    Livewire.on('notify', (message) => {
        toast(message);
    });
});

// Toast notification
function toast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-md shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        'bg-blue-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Confirm dialog
window.confirmAction = (message, callback) => {
    const dialog = document.createElement('div');
    dialog.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm';
    dialog.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 max-w-md w-full">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">${message}</h3>
            <div class="flex justify-end space-x-3">
                <button type="button" class="btn btn-secondary" onclick="this.closest('div[role=dialog]').remove()">
                    Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="this.closest('div[role=dialog]').remove(); ${callback}">
                    Confirm
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(dialog);
};