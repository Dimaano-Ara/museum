        </main>
    </div>
    
    <!-- Scripts -->
    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.createElement('button');
            toggleBtn.className = 'sidebar-toggle';
            toggleBtn.innerHTML = '☰';
            toggleBtn.style.cssText = 'display: none; position: fixed; top: 1rem; left: 1rem; z-index: 1001; background: var(--color-emerald-green); color: white; border: none; padding: 0.5rem 1rem; border-radius: var(--radius-md); cursor: pointer;';
            
            // Show toggle button on mobile
            if (window.innerWidth <= 768) {
                toggleBtn.style.display = 'block';
                document.body.appendChild(toggleBtn);
            }
            
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 768) {
                    toggleBtn.style.display = 'block';
                } else {
                    toggleBtn.style.display = 'none';
                    sidebar.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>
