// Animasi untuk progress bar diskon
document.addEventListener('DOMContentLoaded', function() {
  const progressFill = document.querySelector('.progress-fill');
  if (progressFill) {
    // Trigger reflow untuk memastikan animasi berjalan
    void progressFill.offsetWidth;
  }

  // Animasi loading bar
  const loadingBars = document.querySelectorAll('.loading-bar');
  loadingBars.forEach(bar => {
    bar.style.animation = 'loading 1.5s infinite';
  });
});

// Format input nilai secara otomatis
const nilaiInput = document.getElementById('nilai_list');
if (nilaiInput) {
  nilaiInput.addEventListener('blur', function() {
    // Hapus spasi dan format ulang
    let value = this.value.replace(/\s+/g, '');
    value = value.replace(/,+/g, ',');
    if (value.endsWith(',')) value = value.slice(0, -1);
    this.value = value;
  });
}

// Efek hover pada tombol
const buttons = document.querySelectorAll('.btn');
buttons.forEach(button => {
  button.addEventListener('mouseenter', function() {
    this.style.transform = 'translateY(-2px)';
  });

  button.addEventListener('mouseleave', function() {
    this.style.transform = 'translateY(0)';
  });
});

// Validasi input angka positif
const numberInputs = document.querySelectorAll('input[type="number"]');
numberInputs.forEach(input => {
  input.addEventListener('change', function() {
    if (this.value < 0) {
      this.value = Math.abs(this.value);
    }
  });
});

// Preload logo untuk menghindari flash
const logoUrl = 'logo_telkom.png';
const img = new Image();
img.src = logoUrl;
