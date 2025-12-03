<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tugas (UNGUIDED) 9_GanesGemiPutra - Telkom University</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
  <script>
    function clearResults() {
      const results = document.querySelectorAll('.result');
      let hasVisibleResults = false;
      results.forEach(result => {
        if (result.style.display !== 'none') {
          hasVisibleResults = true;
          result.style.display = 'none';
        }
      });
      const modal = document.getElementById('resetModal');
      const modalIcon = modal.querySelector('.modal-icon i');
      const modalTitle = modal.querySelector('h2');
      const modalText = modal.querySelector('p');

      if (hasVisibleResults) {
        modalIcon.className = 'fas fa-check-circle';
        modalTitle.textContent = 'Reset Berhasil!';
        modalText.textContent = 'Data hasil telah direset dengan sukses.';
      } else {
        modalIcon.className = 'fas fa-times-circle';
        modalTitle.textContent = 'Tidak Ada Data';
        modalText.textContent = 'Tidak ada data yang dapat direset.';
      }
      modal.style.display = 'block';
    }

    // Modal event listeners
    document.addEventListener('DOMContentLoaded', function() {
      const modal = document.getElementById('resetModal');
      const span = document.getElementsByClassName('close')[0];

      span.onclick = function() {
        modal.style.display = 'none';
      }

      window.onclick = function(event) {
        if (event.target == modal) {
          modal.style.display = 'none';
        }
      }
    });
  </script>
</head>
<body>
  <div class="container">
    <!-- Header dengan tema Telkom University -->
    <header class="telkom-header">
      <div class="header-section header-left">
        <div class="logo-wrapper">
          <img src="logo_telkom.png" alt="Logo Telkom University" class="telkom-logo">
          <div class="logo-text">
            <h1>Tugas (UNGUIDED) 9</h1>
            <p class="subtitle">Software Engineering</p>
          </div>
        </div>
      </div>

      <div class="header-section header-center">
        <div class="student-info">
          <h3><i class="fas fa-user-graduate"></i> NIM: 2311104075 </h3>
          <p><i class="fas fa-user"></i> Nama: Ganes Gemi Putra</p>
          <p><i class="fas fa-user-tie"></i> Dosen : Arif Amrulloh S.kom M.kom</p>
        </div>
      </div>

      <div class="header-section header-right">
        <div class="code-snippet">
          <span>Praktikum Pemrograman Web - SE-07-02</span>
        </div>
      </div>
    </header>

    <div class="tasks-grid">
      <!-- TUGAS 1: KONVERSI SUHU -->
      <div class="task-card">
        <div class="task-header">
          <i class="fas fa-thermometer-half"></i>
          <h2>Konversi Suhu</h2>
        </div>
        <div class="task-content">
          <form method="post">
            <div class="form-group">
              <label for="c_temp"><i class="fas fa-temperature-low"></i> Celcius (°C)</label>
              <input type="number" step="any" name="c_temp" id="c_temp" 
                     placeholder="Masukkan nilai Celcius" 
                     value="<?php echo isset($_POST['c_temp']) ? htmlspecialchars($_POST['c_temp']) : '30'; ?>">
            </div>
            
            <div class="form-group">
              <label for="f_temp"><i class="fas fa-temperature-high"></i> Fahrenheit (°F)</label>
              <input type="number" step="any" name="f_temp" id="f_temp"
                     placeholder="Masukkan nilai Fahrenheit"
                     value="<?php echo isset($_POST['f_temp']) ? htmlspecialchars($_POST['f_temp']) : '86'; ?>">
            </div>

            <button type="submit" name="action" value="convert" class="btn">
              <i class="fas fa-exchange-alt"></i> Konversi Suhu
            </button>
            <br>
            <button type="reset" class="btn" style="background: linear-gradient(to right, #28a745, #20c997); font-size: 0.8em; padding: 8px 16px;" onclick="clearResults()">
              <i class="fas fa-undo"></i> Reset
            </button>
          </form>

          <?php
          if (isset($_POST['action']) && $_POST['action'] === 'convert') {
              $c = isset($_POST['c_temp']) ? floatval($_POST['c_temp']) : 0;
              $f = isset($_POST['f_temp']) ? floatval($_POST['f_temp']) : 0;

              $c_to_f = ($c * 9/5) + 32;
              $f_to_c = ($f - 32) * 5/9;
              $c_to_k = $c + 273.15;
              $f_to_k = ($f - 32) * 5/9 + 273.15;

              echo "<div class='result'>
                <h3><i class='fas fa-chart-line'></i> Hasil Konversi Suhu</h3>
                <div class='konversi-grid'>
                  <div class='konversi-item'>
                    <div class='konversi-title'>Celcius → Fahrenheit</div>
                    <div class='konversi-value'>" . number_format($c_to_f, 2) . "<span class='konversi-unit'>°F</span></div>
                    <small style='color: var(--gray);'>$c °C = " . number_format($c_to_f, 2) . " °F</small>
                  </div>
                  <div class='konversi-item'>
                    <div class='konversi-title'>Fahrenheit → Celcius</div>
                    <div class='konversi-value'>" . number_format($f_to_c, 2) . "<span class='konversi-unit'>°C</span></div>
                    <small style='color: var(--gray);'>$f °F = " . number_format($f_to_c, 2) . " °C</small>
                  </div>
                  <div class='konversi-item'>
                    <div class='konversi-title'>Celcius → Kelvin</div>
                    <div class='konversi-value'>" . number_format($c_to_k, 2) . "<span class='konversi-unit'>K</span></div>
                    <small style='color: var(--gray);'>$c °C = " . number_format($c_to_k, 2) . " K</small>
                  </div>
                  <div class='konversi-item'>
                    <div class='konversi-title'>Fahrenheit → Kelvin</div>
                    <div class='konversi-value'>" . number_format($f_to_k, 2) . "<span class='konversi-unit'>K</span></div>
                    <small style='color: var(--gray);'>$f °F = " . number_format($f_to_k, 2) . " K</small>
                  </div>
                </div>
              </div>";
          }
          ?>
        </div>
      </div>

      <!-- TUGAS 2: KALKULATOR DISKON -->
      <div class="task-card">
        <div class="task-header">
          <i class="fas fa-percentage"></i>
          <h2>Kalkulator Diskon</h2>
        </div>
        <div class="task-content">
          <form method="post">
            <div class="form-group">
              <label for="total"><i class="fas fa-shopping-cart"></i> Total Belanja (Rp)</label>
              <input type="number" name="total" id="total"
                     placeholder="Masukkan total belanja"
                     value="<?php echo isset($_POST['total']) ? htmlspecialchars($_POST['total']) : '750000'; ?>">
            </div>

            <button type="submit" name="action" value="discount" class="btn">
              <i class="fas fa-calculator"></i> Hitung Diskon
            </button>
            <br>
            <button type="reset" class="btn" style="background: linear-gradient(to right, #28a745, #20c997); font-size: 0.8em; padding: 8px 16px;" onclick="clearResults()">
              <i class="fas fa-undo"></i> Reset
            </button>
          </form>

          <?php
          if (isset($_POST['action']) && $_POST['action'] === 'discount') {
              $total = isset($_POST['total']) ? floatval($_POST['total']) : 0;
              $diskon = 0;
              $keterangan = "";

              if ($total >= 1000000) {
                  $diskon = 0.30;
                  $keterangan = "Diskon 30% (Belanja ≥ Rp 1.000.000)";
              } elseif ($total >= 500000) {
                  $diskon = 0.20;
                  $keterangan = "Diskon 20% (Belanja ≥ Rp 500.000)";
              } elseif ($total >= 100000) {
                  $diskon = 0.10;
                  $keterangan = "Diskon 10% (Belanja ≥ Rp 100.000)";
              } else {
                  $keterangan = "Tidak ada diskon (Belanja < Rp 100.000)";
              }

              $jumlahDiskon = $total * $diskon;
              $totalBayar = $total - $jumlahDiskon;
              $diskonPersen = $diskon * 100;

              echo "<div class='result'>
                <h3><i class='fas fa-receipt'></i> Detail Pembayaran</h3>
                
                <div class='result-item'>
                  <span class='result-label'>Total Belanja</span>
                  <span class='result-value'>Rp " . number_format($total, 0, ',', '.') . "</span>
                </div>
                
                <div class='result-item'>
                  <span class='result-label'>Diskon ($diskonPersen%)</span>
                  <span class='result-value'>- Rp " . number_format($jumlahDiskon, 0, ',', '.') . "</span>
                </div>
                
                <div class='result-item' style='font-size:1.2rem; padding-top:15px; border-top:2px solid var(--telkom-blue);'>
                  <span class='result-label'>Total Bayar</span>
                  <span class='result-value' style='color:var(--telkom-green); font-weight:700;'>Rp " . number_format($totalBayar, 0, ',', '.') . "</span>
                </div>
                
                <div class='diskon-detail'>
                  <div class='progress-bar'>
                    <div class='progress-fill' style='width:$diskonPersen%'></div>
                    <div class='loading-bar'></div>
                  </div>
                  <p style='background: #fff3e0; padding: 10px; border-radius: 5px; border-left: 4px solid var(--telkom-orange);'>
                    <i class='fas fa-info-circle' style='color: var(--telkom-orange);'></i> $keterangan
                  </p>
                </div>
              </div>";
          }
          ?>
        </div>
      </div>

      <!-- TUGAS 3: MANIPULASI ARRAY -->
      <div class="task-card">
        <div class="task-header">
          <i class="fas fa-chart-bar"></i>
          <h2>Analisis Nilai Mahasiswa</h2>
        </div>
        <div class="task-content">
          <form method="post">
            <div class="form-group">
              <label for="nilai_list"><i class="fas fa-list-ol"></i> Daftar Nilai (pisahkan dengan koma)</label>
              <input type="text" name="nilai_list" id="nilai_list"
                     placeholder="Contoh: 75, 89, 65, 90, 85, 70, 98, 65, 69, 70, 12"
                     value="<?php
                      if (isset($_POST['nilai_list'])) {
                          echo htmlspecialchars($_POST['nilai_list']);
                      } else {
                          echo '75, 89, 65, 90, 85, 70, 98, 65, 69, 70, 12';
                      }
                     ?>">
            </div>

            <button type="submit" name="action" value="array" class="btn">
              <i class="fas fa-chart-pie"></i> Analisis Nilai
            </button>
            <br>
            <button type="reset" class="btn" style="background: linear-gradient(to right, #28a745, #20c997); font-size: 0.8em; padding: 8px 16px;" onclick="clearResults()">
              <i class="fas fa-undo"></i> Reset
            </button>
          </form>

          <?php
          if (isset($_POST['action']) && $_POST['action'] === 'array') {
              $raw = trim($_POST['nilai_list']);
              $parts = array_filter(array_map('trim', explode(',', $raw)));
              $nilai = array_map('floatval', $parts);

              if (count($nilai) > 0) {
                  $max = max($nilai);
                  $min = min($nilai);
                  $rata = array_sum($nilai) / count($nilai);
                  $lulus = 0;
                  $tidakLulus = 0;
                  
                  foreach ($nilai as $n) {
                      if ($n >= 70) $lulus++;
                      else $tidakLulus++;
                  }
                  
                  $persenLulus = count($nilai) > 0 ? ($lulus / count($nilai)) * 100 : 0;
                  
                  $sorted = $nilai;
                  rsort($sorted);

                  echo "<div class='result'>
                    <h3><i class='fas fa-chart-bar'></i> Statistik Nilai Mahasiswa</h3>
                    
                    <div class='nilai-statistik'>
                      <div class='stat-box stat-1'>
                        <div class='stat-value'>" . number_format($rata, 1) . "</div>
                        <div class='stat-label'>Rata-rata Kelas</div>
                      </div>
                      
                      <div class='stat-box stat-2'>
                        <div class='stat-value'>$max</div>
                        <div class='stat-label'>Nilai Tertinggi</div>
                      </div>
                      
                      <div class='stat-box stat-3'>
                        <div class='stat-value'>$min</div>
                        <div class='stat-label'>Nilai Terendah</div>
                      </div>
                      
                      <div class='stat-box stat-4'>
                        <div class='stat-value'>$lulus</div>
                        <div class='stat-label'>Lulus (≥70)</div>
                      </div>
                    </div>
                    
                    <div class='result-item'>
                      <span class='result-label'>Jumlah Mahasiswa</span>
                      <span class='result-value'>" . count($nilai) . " orang</span>
                    </div>
                    
                    <div class='result-item'>
                      <span class='result-label'>Tidak Lulus (<70)</span>
                      <span class='result-value'>$tidakLulus orang</span>
                    </div>
                    
                    <div class='result-item'>
                      <span class='result-label'>Persentase Kelulusan</span>
                      <span class='result-value'>" . number_format($persenLulus, 1) . "%</span>
                    </div>
                    
                    <div class='result-item'>
                      <span class='result-label'>Urutan Nilai (Tertinggi → Terendah)</span>
                    </div>
                    
                    <div class='nilai-list'>
                  ";
                  
                  foreach ($sorted as $n) {
                      $class = $n >= 70 ? 'nilai-lulus' : 'nilai-tidak-lulus';
                      echo "<span class='nilai-item $class'>$n</span>";
                  }
                  
                  echo "</div></div>";
              } else {
                  echo "<div class='result'>
                    <h3><i class='fas fa-exclamation-triangle'></i> Kesalahan Input</h3>
                    <p style='color: #d32f2f; padding: 10px; background: #ffebee; border-radius: 5px;'>
                      <i class='fas fa-exclamation-circle'></i> Masukkan nilai yang valid (pisahkan dengan koma).
                    </p>
                  </div>";
              }
          }
          ?>
        </div>
      </div>
    </div>

    <!-- Footer dengan tema Telkom University -->
    <footer class="telkom-footer">
      <div class="footer-content">
        <div class="footer-logo">
          <img src="logo_telkom.png"
               alt="Logo Telkom University">
          <div>
            <h3 style="color: white; margin-bottom: 5px;">Telkom University</h3>
            <p style="color: rgba(255, 255, 255, 0.9); font-size: 0.9rem; margin-top: -10px;">PURWOKERTO</p>
          </div>
        </div>

        <div style="text-align: center;">
          <p class="telkom-motto">"Creating the Future"</p>
          <p style="margin-top: 10px; color: rgba(255, 255, 255, 0.8);">
            <i class="fas fa-user-graduate"></i> <strong>Ganes Gemi Putra</strong><br>
            <span style="font-size: 0.85rem;">Tugas (UNGUIDED) 9 - Pemrograman Web</span>
          </p>
        </div>

        <div style="text-align: right;">
          <p><i class="fas fa-code"></i> PHP Interaktif</p>
          <p><i class="fas fa-laptop-code"></i> Konversi, Diskon & Analisis Array</p>
        </div>
      </div>

      <div class="copyright">
        <p>&copy; 2025 Telkom University - Fakultas Informatika.</p>
        <p style="font-size: 0.8rem; margin-top: 5px; color: rgba(255, 255, 255, 0.7);">
          <i class="fas fa-laptop-code"></i> Dibuat dengan PHP, HTML5, CSS3, dan Font Awesome
        </p>
      </div>
    </footer>
  </div>

  <!-- Modal for reset notification -->
  <div id="resetModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <div class="modal-icon"><i class="fas fa-check-circle"></i></div>
      <h2>Reset Berhasil!</h2>
      <p>Data hasil telah direset dengan sukses.</p>
    </div>
  </div>

</body>
</html>
