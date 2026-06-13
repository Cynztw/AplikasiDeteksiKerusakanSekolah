        </div>
    <?php if (!in_array($_GET['page'] ?? '', ['login', 'register', 'change-password'])): ?>
    </div>
    <?php endif; ?>
    
    <!-- Close auth-container or main-wrapper -->
    </div>
    
    <!-- Footer -->
    <footer>
        <p>&copy; 2024 SMARTFIX - School Maintenance Reporting System. All rights reserved.</p>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Dark Mode -->
    <script src="/SMARTFIX/public/js/darkmode.js"></script>
    
    <!-- App JS -->
    <script src="/SMARTFIX/public/js/app.js"></script>
</body>
</html>
