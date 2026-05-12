<footer class="py-5 mt-5" style="background-color: #f1f1f1; border-top: 1px solid #ddd; width: 100%;">
    <div class="container text-center">
        <p class="text-muted fw-bold mb-4">Official National Partners</p>
        
        <div class="d-flex flex-wrap justify-content-center gap-3 gap-md-5 grayscale-logos opacity-75 mb-4">
            <span class="partner-tag">NDLI</span>
            <span class="partner-tag">NPTEL</span>
            <span class="partner-tag">SHODHGANGA</span>
            <span class="partner-tag">E-GYANKOSH</span>
        </div>
        
        <hr class="mx-auto" style="width: 80%; opacity: 0.2;">
        
        <p class="mt-4 mb-0" style="font-size: 0.9rem; color: #666;">
            &copy; 2026 <strong>Index ERP</strong>. All rights reserved.
        </p>
    </div>
</footer>

<style>
    /* Mobile-la logos nalla theriyanum-nu chinna polish */
    .partner-tag {
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 0.85rem;
        padding: 5px 10px;
    }
    
    .grayscale-logos span {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .grayscale-logos span:hover {
        color: var(--accent-orange);
        opacity: 1;
    }

    /* Footer mobile screen-la cut aagama irukka */
    @media (max-width: 576px) {
        .grayscale-logos {
            gap: 1.5rem !important; /* Mobile-la gap kammi pannuvom */
        }
        footer {
            padding-left: 15px;
            padding-right: 15px;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>