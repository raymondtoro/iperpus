// Preserve sidebar scroll position saat navigasi
window.addEventListener('beforeunload', function() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sessionStorage.setItem('sidebarScrollPos', sidebar.scrollTop);
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        // Restore scroll position
        const savedPos = sessionStorage.getItem('sidebarScrollPos');
        if (savedPos) {
            sidebar.scrollTop = parseInt(savedPos);
            sessionStorage.removeItem('sidebarScrollPos');
        }
        
        // Restore sidebar state
        const sidebarState = sessionStorage.getItem('sidebarState');
        if (sidebarState === 'hidden') {
            sidebar.classList.add('hide');
        }
    }
});

// Note: toggleSidebar function is defined in layout.blade.php head section
// Do not redefine here to avoid conflicts

// Prevent auto-scroll to top
if ('scrollRestoration' in window.history) {
    window.history.scrollRestoration = 'manual';
}
function openModal(id){
    document.getElementById('deleteForm').action = '/admin/buku/' + id;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeModal(){
    document.getElementById('deleteModal').style.display = 'none';
}

function outsideClick(e){
    if(e.target.id === 'deleteModal'){
        closeModal();
    }
}
