    </main>
    
    <!-- Footer -->
    <footer style="background: #1C2B27; padding: 3rem 2rem 1.5rem; border-top: none; margin-top: 0;">
        <div style="max-width: 1400px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr repeat(3, 1fr); gap: 3rem; margin-bottom: 2.5rem;">
                <div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.15rem; color: #ffffff; margin-bottom: 0.875rem; font-weight: 600;">OrMin Heritage Museum</h3>
                    <p style="color: rgba(255,255,255,0.5); line-height: 1.7; font-size: 0.875rem; max-width: 280px;">
                        Preserving and showcasing the rich cultural heritage of Calapan City through innovative technology.
                    </p>
                </div>
                
                <div>
                    <h4 style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: rgba(255,255,255,0.4); margin-bottom: 1rem;">Navigation</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 0.6rem;"><a href="<?php echo BASE_URL; ?>" style="color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.875rem; transition: color 0.15s ease;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">Home</a></li>
                        <li style="margin-bottom: 0.6rem;"><a href="<?php echo BASE_URL; ?>artifacts" style="color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.875rem; transition: color 0.15s ease;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">Artifacts</a></li>
                        <li style="margin-bottom: 0.6rem;"><a href="<?php echo BASE_URL; ?>about" style="color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.875rem; transition: color 0.15s ease;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">About</a></li>
                        <li><a href="<?php echo BASE_URL; ?>contact" style="color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.875rem; transition: color 0.15s ease;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: rgba(255,255,255,0.4); margin-bottom: 1rem;">Visit Us</h4>
                    <p style="color: rgba(255,255,255,0.55); line-height: 1.8; font-size: 0.875rem;">
                        Calapan City Museum<br>
                        Calapan City, Oriental Mindoro<br>
                        Philippines
                    </p>
                </div>
                
                <div>
                    <h4 style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: rgba(255,255,255,0.4); margin-bottom: 1rem;">Contact</h4>
                    <p style="color: rgba(255,255,255,0.55); line-height: 1.8; font-size: 0.875rem;">
                        info@calapanheritage.ph<br>
                        (043) XXX-XXXX<br>
                        Mon–Sat, 9AM–5PM
                    </p>
                </div>
            </div>
            
            <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                <p style="color: rgba(255,255,255,0.35); font-size: 0.8rem;">
                    &copy; <?php echo date('Y'); ?> OrMin Heritage Museum. All rights reserved.
                </p>
                <p style="color: rgba(255,255,255,0.25); font-size: 0.75rem;">Calapan City, Oriental Mindoro</p>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Navigation Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggle = document.getElementById('navbarToggle');
            const navbarMenu = document.getElementById('navbarMenu');
            
            if (navbarToggle && navbarMenu) {
                navbarToggle.addEventListener('click', function() {
                    navbarMenu.classList.toggle('active');
                    navbarToggle.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
