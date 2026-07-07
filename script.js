document.addEventListener('DOMContentLoaded', function () {
    const genderButtons = document.querySelectorAll('.gender-btn');
    const genderInput = document.getElementById('gender');
    const heightInput = document.getElementById('height');
    const weightInput = document.getElementById('weight');
    const form = document.getElementById('bmiForm');

    // Handle Gender Selection
    genderButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            genderButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            genderInput.value = this.dataset.gender;

            // Animasi klik
            this.style.transform = 'scale(0.95)';
            setTimeout(() => { this.style.transform = ''; }, 150);
        });
    });

    // Form Validation
    if (form) {
        form.addEventListener('submit', function (e) {
            const height = parseFloat(heightInput.value);
            const weight = parseFloat(weightInput.value);

            if (isNaN(height) || isNaN(weight)) {
                e.preventDefault();
                showNotification('Mohon isi tinggi dan berat badan!', 'error');
                return false;
            }
            if (height < 50 || height > 250) {
                e.preventDefault();
                showNotification('Tinggi badan harus antara 50 - 250 cm!', 'error');
                return false;
            }
            if (weight < 10 || weight > 300) {
                e.preventDefault();
                showNotification('Berat badan harus antara 10 - 300 kg!', 'error');
                return false;
            }
            showNotification('Menghitung BMI kamu...', 'success');
        });
    }

    // Cek Error dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    if (error) {
        setTimeout(() => {
            showNotification('Input tidak valid! Mohon isi dengan benar.', 'error');
        }, 500);
    }
});

// Fungsi Notifikasi
function showNotification(message, type) {
    const existing = document.querySelector('.notification');
    if (existing) existing.remove();

    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
        setTimeout(() => notification.remove(), 400);
    }, 3000);
}

// Fungsi Copy Link
function copyLink() {
    const input = document.getElementById('shareLink');
    if (!input) return;

    input.select();
    input.setSelectionRange(0, 99999);

    try {
        document.execCommand('copy');
        const btn = document.querySelector('.copy-btn');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<span>✓ Tersalin!</span>';
        btn.style.background = 'linear-gradient(135deg, #2ecc71 0%, #27ae60 100%)';
        showNotification('Link berhasil disalin!', 'success');
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.style.background = '';
        }, 2000);
    } catch (err) {
        showNotification('Gagal menyalin link', 'error');
    }
}