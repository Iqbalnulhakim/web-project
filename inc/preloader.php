<!-- ***** Preloader Start ***** -->
<div id="preloader">
    <div class="baraka-preloader">
        <div class="preloader-logo">
            <div class="logo-text">BARAKA</div>
            <div class="logo-subtext">Mitra Wisesa</div>
            <div class="logo-tagline">Fast & Trust Pest Control</div>
        </div>
        <div class="preloader-progress">
            <div class="progress-bar"></div>
        </div>
        <div class="preloader-status">Memuat sistem pengendalian hama...</div>
    </div>
</div>
<!-- ***** Preloader End ***** -->

<style>
/* Preloader Styles */
#preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1a5f23 0%, #2d8a3a 50%, #1a5f23 100%);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
}

.baraka-preloader {
    text-align: center;
    color: white;
    font-family: 'Poppins', sans-serif;
}

.preloader-logo {
    margin-bottom: 30px;
}

.logo-text {
    font-size: 3.5rem;
    font-weight: 800;
    color: #fff;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    letter-spacing: 3px;
    margin-bottom: 5px;
}

.logo-subtext {
    font-size: 1.4rem;
    color: #e8f5e9;
    margin-bottom: 5px;
    letter-spacing: 2px;
    font-weight: 300;
}

.logo-tagline {
    font-size: 1rem;
    color: #ffd700;
    font-style: italic;
    margin-top: 10px;
}

.preloader-progress {
    width: 250px;
    height: 6px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    margin: 25px auto;
    overflow: hidden;
    position: relative;
}

.progress-bar {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #ffd700 0%, #ffed4e 100%);
    border-radius: 10px;
    animation: progressAnimation 2s ease-in-out infinite;
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.preloader-status {
    font-size: 0.9rem;
    color: #e8f5e9;
    margin-top: 20px;
    font-weight: 300;
}

/* Animation */
@keyframes progressAnimation {
    0% {
        width: 0%;
        transform: translateX(-100%);
    }
    50% {
        width: 60%;
    }
    100% {
        width: 100%;
        transform: translateX(0%);
    }
}

/* Preloader Hidden State */
#preloader.hidden {
    opacity: 0;
    visibility: hidden;
}

/* Responsive Design */
@media (max-width: 768px) {
    .logo-text {
        font-size: 2.5rem;
    }
    
    .logo-subtext {
        font-size: 1.1rem;
    }
    
    .logo-tagline {
        font-size: 0.9rem;
    }
    
    .preloader-progress {
        width: 200px;
    }
}

@media (max-width: 480px) {
    .logo-text {
        font-size: 2rem;
    }
    
    .logo-subtext {
        font-size: 1rem;
    }
    
    .preloader-progress {
        width: 180px;
    }
}
</style>

<script>
// Preloader JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const preloader = document.getElementById('preloader');
    let progress = 0;
    const progressBar = document.querySelector('.progress-bar');
    const statusText = document.querySelector('.preloader-status');
    
    const statusMessages = [
        'Memuat sistem pengendalian hama...',
        'Menyiapkan solusi pest control...',
        'Mengoptimasi metode anti rayap...',
        'Mempersiapkan tim teknis profesional...',
        'Hampir selesai...'
    ];
    
    // Simulate loading progress
    const loadingInterval = setInterval(() => {
        progress += Math.random() * 12 + 3;
        if (progress >= 100) {
            progress = 100;
            clearInterval(loadingInterval);
            
            statusText.textContent = 'Siap! Melayani dengan Fast & Trust';
            
            // Hide preloader after completion
            setTimeout(() => {
                preloader.classList.add('hidden');
                
                // Remove preloader from DOM after animation completes
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }, 800);
        }
        
        progressBar.style.width = progress + '%';
        
        // Update status text based on progress
        if (progress < 20) {
            statusText.textContent = statusMessages[0];
        } else if (progress < 40) {
            statusText.textContent = statusMessages[1];
        } else if (progress < 60) {
            statusText.textContent = statusMessages[2];
        } else if (progress < 80) {
            statusText.textContent = statusMessages[3];
        } else {
            statusText.textContent = statusMessages[4];
        }
        
    }, 300);
    
    // Fallback: hide preloader if page takes too long to load
    setTimeout(() => {
        if (preloader && !preloader.classList.contains('hidden')) {
            preloader.classList.add('hidden');
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        }
    }, 6000); // 6 seconds timeout
});

// Also hide preloader when window is fully loaded
window.addEventListener('load', function() {
    const preloader = document.getElementById('preloader');
    if (preloader && !preloader.classList.contains('hidden')) {
        setTimeout(() => {
            preloader.classList.add('hidden');
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        }, 1000);
    }
});
</script>