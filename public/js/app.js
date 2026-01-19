document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const createNoteBtn = document.getElementById('create-note-btn');
    const noteModal = document.getElementById('note-modal');
    const deleteModal = document.getElementById('delete-modal');
    const closeModal = document.querySelector('.close-modal');
    const closeDeleteModal = document.querySelector('.close-delete-modal');
    const noteForm = document.getElementById('note-form');
    const noteIdInput = document.getElementById('note-id');
    const noteTitleInput = document.getElementById('note-title');
    const noteContentInput = document.getElementById('note-content');
    const noteCategoryInput = document.getElementById('note-category');
    const modalTitle = document.getElementById('modal-title');
    const cancelNoteBtn = document.getElementById('cancel-note');
    const cancelDeleteBtn = document.getElementById('cancel-delete');
    const confirmDeleteBtn = document.getElementById('confirm-delete');
    const searchInput = document.getElementById('search-notes');
    
    // Current note being deleted
    let noteToDelete = null;

    // CSRF Token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Event Listeners
    createNoteBtn.addEventListener('click', openCreateNoteModal);
    closeModal.addEventListener('click', closeNoteModal);
    closeDeleteModal.addEventListener('click', closeDeleteNoteModal);
    noteForm.addEventListener('submit', handleNoteSubmit);
    cancelNoteBtn.addEventListener('click', closeNoteModal);
    cancelDeleteBtn.addEventListener('click', closeDeleteNoteModal);
    confirmDeleteBtn.addEventListener('click', deleteNote);
    searchInput.addEventListener('input', debounce(searchNotes, 300));

    // Add event listeners for edit and delete buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-note') || e.target.closest('.edit-note')) {
            const noteId = e.target.dataset.id || e.target.closest('.edit-note').dataset.id;
            openEditNoteModal(noteId);
        }
        
        if (e.target.classList.contains('delete-note') || e.target.closest('.delete-note')) {
            const noteId = e.target.dataset.id || e.target.closest('.delete-note').dataset.id;
            openDeleteNoteModal(noteId);
        }
    });

    // Functions
    function openCreateNoteModal() {
        modalTitle.textContent = 'Create New Note';
        noteIdInput.value = '';
        noteTitleInput.value = '';
        noteContentInput.value = '';
        noteCategoryInput.value = '';
        noteModal.style.display = 'block';
    }

    function openEditNoteModal(noteId) {
        modalTitle.textContent = 'Edit Note';
        
        // Fetch note data
        fetch(`/notes/${noteId}`)
            .then(response => response.json())
            .then(data => {
                noteIdInput.value = data.id;
                noteTitleInput.value = data.title;
                noteContentInput.value = data.content;
                noteCategoryInput.value = data.category || '';
                noteModal.style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching note:', error);
                showNotification('Error loading note data', 'error');
            });
    }

    function openDeleteNoteModal(noteId) {
        noteToDelete = noteId;
        deleteModal.style.display = 'block';
    }

    function closeNoteModal() {
        noteModal.style.display = 'none';
    }

    function closeDeleteNoteModal() {
        deleteModal.style.display = 'none';
    }

    function handleNoteSubmit(e) {
        e.preventDefault();
        
        const noteId = noteIdInput.value;
        const title = noteTitleInput.value;
        const content = noteContentInput.value;
        const category = noteCategoryInput.value;
        
        const formData = {
            title: title,
            content: content,
            category: category,
            _token: csrfToken
        };
        
        const url = noteId ? `/notes/${noteId}` : '/notes';
        const method = noteId ? 'PUT' : 'POST';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            closeNoteModal();
            showNotification(noteId ? 'Note updated successfully!' : 'Note created successfully!', 'success');
            // Reload the page to show updated notes
            window.location.reload();
        })
        .catch(error => {
            console.error('Error saving note:', error);
            showNotification('Error saving note', 'error');
        });
    }

    function deleteNote() {
        if (!noteToDelete) return;
        
        fetch(`/notes/${noteToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            closeDeleteNoteModal();
            showNotification('Note deleted successfully!', 'success');
            // Remove the deleted note from DOM or reload
            const noteElement = document.querySelector(`.note-card[data-id="${noteToDelete}"]`);
            if (noteElement) {
                noteElement.remove();
            } else {
                window.location.reload();
            }
            
            // Check if there are no notes left
            if (document.querySelectorAll('.note-card').length === 0) {
                const notesContainer = document.getElementById('notes-container');
                notesContainer.innerHTML = '<div class="no-notes"><p>You don\'t have any notes yet. Create your first note!</p></div>';
            }
        })
        .catch(error => {
            console.error('Error deleting note:', error);
            showNotification('Error deleting note', 'error');
        });
    }

    function searchNotes() {
        const searchTerm = searchInput.value.toLowerCase();
        const noteCards = document.querySelectorAll('.note-card');
        
        noteCards.forEach(card => {
            const title = card.querySelector('.note-title').textContent.toLowerCase();
            const content = card.querySelector('.note-content').textContent.toLowerCase();
            const category = card.querySelector('.note-category').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || content.includes(searchTerm) || category.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show message if no results
        const visibleNotes = document.querySelectorAll('.note-card[style="display: block;"]');
        const noNotes = document.querySelector('.no-notes');
        
        if (visibleNotes.length === 0 && searchTerm !== '') {
            if (!noNotes) {
                const notesContainer = document.getElementById('notes-container');
                const noResults = document.createElement('div');
                noResults.className = 'no-notes';
                noResults.innerHTML = '<p>No notes match your search.</p>';
                notesContainer.appendChild(noResults);
            } else {
                noNotes.innerHTML = '<p>No notes match your search.</p>';
                noNotes.style.display = 'block';
            }
        } else if (noNotes) {
            if (searchTerm === '' && document.querySelectorAll('.note-card').length === 0) {
                noNotes.innerHTML = '<p>You don\'t have any notes yet. Create your first note!</p>';
                noNotes.style.display = 'block';
            } else {
                noNotes.style.display = 'none';
            }
        }
    }

    function showNotification(message, type = 'info') {
        // Create notification element if it doesn't exist
        let notification = document.getElementById('notification');
        if (!notification) {
            notification = document.createElement('div');
            notification.id = 'notification';
            document.body.appendChild(notification);
        }
        
        // Set notification content and class
        notification.textContent = message;
        notification.className = `notification ${type}`;
        notification.style.display = 'block';
        
        // Hide notification after 3 seconds
        setTimeout(() => {
            notification.style.display = 'none';
        }, 3000);
    }

    // Helper function for debouncing the search input
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
});