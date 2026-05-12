</div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



<script>
    const sidebar = document.getElementById('sidebar-wrapper');
    const toggleBtn = document.getElementById('menu-toggle');

    // JS-ah vachu animation and responsive handle panrom
    toggleBtn.addEventListener('click', function() {
        // Mobile-la irundha 'show-mobile' class-ah toggle pannu
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('show-mobile');
        } else {
            // Desktop logic (neenga desktop-la persistent-nu sonnadhala ippo idhu dheriyaadhu)
            console.log("Desktop sidebar is persistent.");
        }
    });

    // Sidebar veliya click panna close aagura logic (For Mobile)
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show-mobile');
            }
        }
    });

    // Content Entrance Animation using JS
    window.onload = () => {
        const content = document.getElementById('page-content');
        content.style.opacity = '0';
        content.style.transform = 'translateY(10px)';
        
        setTimeout(() => {
            content.style.transition = 'all 0.5s ease-out';
            content.style.opacity = '1';
            content.style.transform = 'translateY(0)';
        }, 100);
    };
</script>
<script>
    document.getElementById("menu-toggle").onclick = function() {
        document.getElementById("sidebar-wrapper").classList.toggle("show-mobile");
    };
</script>
</body>
</html>