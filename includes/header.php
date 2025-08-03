<header class="header">
    <div class="header-content">
        <div class="logo">
            <div class="logo-icon">🏥</div>
            <div>
                <h1>MediCare Pro</h1>
                <div style="font-size: 0.75rem; opacity: 0.8; font-weight: 400;">Advanced Hospital Management</div>
            </div>
        </div>
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 2)); ?>
            </div>
            <div class="user-details">
                <span style="font-weight: 600;">Welcome back!</span>
                <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                <span>🚪</span> Logout
            </a>
        </div>
    </div>
</header>

<style>
.badge {
    padding: 0.375rem 0.75rem;
    border-radius: var(--radius);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: inline-block;
}

.badge-scheduled {
    background: linear-gradient(135deg, var(--info-color) 0%, #228be6 100%);
    color: var(--white);
}

.badge-completed {
    background: linear-gradient(135deg, var(--success-color) 0%, #40c057 100%);
    color: var(--white);
}

.badge-cancelled {
    background: linear-gradient(135deg, var(--danger-color) 0%, #fa5252 100%);
    color: var(--white);
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(8px);
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background: var(--white);
    margin: 3% auto;
    padding: 0;
    border-radius: var(--radius-xl);
    width: 90%;
    max-width: 700px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-xl);
    animation: slideInFromTop 0.4s ease-out;
}

@keyframes slideInFromTop {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 50%, var(--secondary-light) 100%);
    color: var(--white);
    padding: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.modal-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.5;
}

.modal-header h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 1.5rem;
    font-weight: 600;
    position: relative;
    z-index: 1;
}

.modal-body {
    padding: 2rem;
    position: relative;
}

.close {
    color: var(--white);
    font-size: 1.75rem;
    font-weight: bold;
    cursor: pointer;
    background: none;
    border: none;
    padding: 0.5rem;
    border-radius: 50%;
    transition: var(--transition);
    position: relative;
    z-index: 1;
}

.close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg);
}

/* Search and Filter Enhancement */
.search-filter {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 2rem;
    align-items: center;
    background: var(--white);
    padding: 1.5rem;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    border: 1px solid var(--gray-200);
}

.search-input {
    flex: 1;
    padding: 0.875rem 1.25rem;
    border: 2px solid var(--gray-300);
    border-radius: var(--radius-lg);
    font-size: 1rem;
    transition: var(--transition);
    background: var(--white);
    box-shadow: var(--shadow-sm);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(0, 168, 150, 0.1);
    transform: translateY(-1px);
}

.search-input::placeholder {
    color: var(--gray-400);
}
</style>
