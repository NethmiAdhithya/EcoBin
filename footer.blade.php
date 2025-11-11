<footer class="footer">
    <div class="footer-content">
        <div class="footer-main">
            <span class="footer-logo">EcoBin</span>
            <span class="footer-copyright"> Waste Management</span>
        </div>
        <div class="footer-links">
            <a href="/privacy">Privacy</a>
            <a href="/home">Terms</a>
            <a href="/contact">Contact</a>
        </div>
    </div>
</footer>

<style>
.footer {
    background: #2d332d;
    color: white;
    padding: 15px 0;
    margin-top: auto;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.footer-main {
    display: flex;
    align-items: center;
    gap: 15px;
}

.footer-logo {
    font-weight: bold;
    font-size: 1.1rem;
}

.footer-copyright {
    font-size: 0.85rem;
    color: #e0e0e0;
}

.footer-links {
    display: flex;
    gap: 20px;
}

.footer-links a {
    color: #e0e0e0;
    text-decoration: none;
    font-size: 0.85rem;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: #fff;
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .footer-main {
        flex-direction: column;
        gap: 5px;
    }
    
    .footer-links {
        gap: 15px;
    }
    
    .footer {
        padding: 12px 0;
    }
}
</style>