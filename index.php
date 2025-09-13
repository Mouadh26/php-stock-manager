<style>
    .nav-right {
        margin-left: auto;
        display: flex;
        gap: 10px;
    }
    
    .logout-btn {
        background-color: #dc3545;
    }
    
    .logout-btn:hover {
        background-color: #c82333;
    }
</style>

<nav>
    <div class="nav-right">
        <button onclick="window.location.href='settings.php'" class="settings-btn">
            <i class="fas fa-cog"></i> Paramètres
        </button>
        <button onclick="window.location.href='logout.php'" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </button>
    </div>
</nav> 