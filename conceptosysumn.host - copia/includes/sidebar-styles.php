<?php
// includes/sidebar-styles.php
// Estilos CSS para el sidebar (para incluir en todas las páginas)
?>
<style>
.sidebar {
    width: 280px;
    background: linear-gradient(180deg, #1a1e2b 0%, #2d3345 100%);
    color: #fff;
    display: flex;
    flex-direction: column;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
}
.sidebar-header {
    padding: 30px 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.sidebar-header h2 {
    font-size: 1.5em;
    color: #fff;
    font-weight: 600;
    margin-bottom: 4px;
}
.sidebar-header p {
    font-size: 0.85em;
    color: #94a3b8;
}
.sidebar-menu {
    flex: 1;
    padding: 24px 16px;
}
.menu-section {
    margin-bottom: 32px;
}
.menu-section-title {
    font-size: 0.7em;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #667eea;
    font-weight: 600;
    margin-bottom: 16px;
    padding-left: 12px;
}
.menu-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    margin-bottom: 4px;
    border-radius: 10px;
    color: #cbd5e0;
    font-size: 0.95em;
    cursor: pointer;
    transition: all 0.2s ease;
}
.menu-item:hover {
    background: rgba(102, 126, 234, 0.2);
    color: white;
}
.menu-item.active {
    background: linear-gradient(90deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 16px -4px rgba(102, 126, 234, 0.4);
}
.menu-item .icon {
    margin-right: 12px;
    font-size: 1.2em;
    width: 24px;
    text-align: center;
}
.menu-link {
    text-decoration: none;
    color: inherit;
    display: block;
    width: 100%;
}
</style>