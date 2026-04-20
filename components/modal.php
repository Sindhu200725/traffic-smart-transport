<?php
// components/modal.php - Improved modal component with better functionality
?>
<div class="modal hidden" id="genericModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Modal Title</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="modalMessage">Modal content goes here</div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" id="modalCancelBtn">Cancel</button>
            <button class="btn-primary" id="modalConfirmBtn">Confirm</button>
        </div>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    animation: fadeIn 0.3s ease;
}
.modal-content {
    background-color: white;
    margin: 10% auto;
    padding: 0;
    border-radius: 20px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 20px 40px rgba(124, 58, 237, 0.2);
    animation: slideDown 0.3s ease;
}
.modal-header {
    padding: 1.5rem 1.5rem 0.5rem 1.5rem;
    border-bottom: 1px solid #ede9fe;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.modal-header h3 {
    color: #1f1a3e;
    font-size: 1.3rem;
    font-weight: 600;
}
.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s;
    line-height: 1;
}
.close:hover {
    color: #7c3aed;
}
.modal-body {
    padding: 1.5rem;
    color: #4b5563;
    line-height: 1.6;
}
.modal-footer {
    padding: 1rem 1.5rem 1.5rem 1.5rem;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    border-top: 1px solid #ede9fe;
}
.btn-secondary {
    background: #f3f4f6;
    color: #4b5563;
    padding: 10px 20px;
    border: none;
    border-radius: 40px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s;
}
.btn-secondary:hover {
    background: #e5e7eb;
    transform: translateY(-2px);
}
.btn-primary {
    background: #7c3aed;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 40px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s;
}
.btn-primary:hover {
    background: #5b21b6;
    transform: translateY(-2px);
}
.modal.show {
    display: block;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes slideDown {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
@media (max-width: 768px) {
    .modal-content {
        margin: 20% auto;
        width: 95%;
    }
    .modal-footer {
        flex-direction: column;
    }
    .modal-footer button {
        width: 100%;
    }
}
</style>

<script>
// Global modal functions
var modalCallbacks = {
    confirm: null,
    cancel: null
};

function showModal(title, message, onConfirm, onCancel) {
    var modal = document.getElementById('genericModal');
    var modalTitle = document.getElementById('modalTitle');
    var modalMessage = document.getElementById('modalMessage');
    var confirmBtn = document.getElementById('modalConfirmBtn');
    var cancelBtn = document.getElementById('modalCancelBtn');
    var closeBtn = document.querySelector('#genericModal .close');
    
    // Set content
    if (modalTitle) modalTitle.textContent = title;
    if (modalMessage) modalMessage.innerHTML = message;
    
    // Store callbacks
    modalCallbacks.confirm = onConfirm || null;
    modalCallbacks.cancel = onCancel || null;
    
    // Remove old event listeners by cloning buttons
    var newConfirmBtn = confirmBtn.cloneNode(true);
    var newCancelBtn = cancelBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
    cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);
    
    // Add new event listeners
    newConfirmBtn.onclick = function() {
        if (modalCallbacks.confirm) {
            modalCallbacks.confirm();
        }
        closeModal();
    };
    
    newCancelBtn.onclick = function() {
        if (modalCallbacks.cancel) {
            modalCallbacks.cancel();
        }
        closeModal();
    };
    
    // Close handlers
    var closeModalFunction = function() {
        closeModal();
    };
    
    if (closeBtn) closeBtn.onclick = closeModalFunction;
    
    // Click outside to close
    modal.onclick = function(e) {
        if (e.target === modal) {
            closeModal();
        }
    };
    
    // Show modal with animation
    modal.style.display = 'block';
    setTimeout(function() {
        modal.classList.add('show');
    }, 10);
}

function closeModal() {
    var modal = document.getElementById('genericModal');
    modal.classList.remove('show');
    setTimeout(function() {
        modal.style.display = 'none';
        // Reset callbacks
        modalCallbacks.confirm = null;
        modalCallbacks.cancel = null;
    }, 300);
}

// Alert modal (simple message with OK button)
function showAlert(title, message, onOk) {
    showModal(title, message, onOk, null);
}

// Confirm modal (yes/no)
function showConfirm(title, message, onConfirm, onCancel) {
    showModal(title, message, onConfirm, onCancel);
}

// Toast notification function
function showToast(message, type = 'success') {
    var toast = document.createElement('div');
    toast.className = 'toast-notification toast-' + type;
    toast.innerHTML = '<i class="fas ' + (type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle')) + '"></i> ' + message;
    toast.style.cssText = 'position:fixed;bottom:20px;right:20px;background:' + (type === 'success' ? '#10b981' : (type === 'error' ? '#ef4444' : '#3b82f6')) + ';color:white;padding:12px 24px;border-radius:12px;z-index:10000;box-shadow:0 4px 12px rgba(0,0,0,0.15);animation:slideInRight 0.3s ease;cursor:pointer';
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(function() { toast.remove(); }, 300);
    }, 3000);
    toast.onclick = function() { toast.remove(); };
}

// Add animations for toast
var style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Export functions to global scope
window.showModal = showModal;
window.closeModal = closeModal;
window.showAlert = showAlert;
window.showConfirm = showConfirm;
window.showToast = showToast;
</script>