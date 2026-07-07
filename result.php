<?php
$gender = isset($_GET['gender']) ? $_GET['gender'] : 'M';
$height = isset($_GET['height']) ? floatval($_GET['height']) : 0;
$weight = isset($_GET['weight']) ? floatval($_GET['weight']) : 0;
$bmi = isset($_GET['bmi']) ? floatval($_GET['bmi']) : 0;
$category = isset($_GET['category']) ? $_GET['category'] : '';
$categoryColor = isset($_GET['categoryColor']) ? urldecode($_GET['categoryColor']) : '#2ecc71';
$advice = isset($_GET['advice']) ? urldecode($_GET['advice']) : '';
$idealMin = isset($_GET['idealMin']) ? floatval($_GET['idealMin']) : 0;
$idealMax = isset($_GET['idealMax']) ? floatval($_GET['idealMax']) : 0;

if ($bmi <= 0) { header("Location: index.html?error=invalid"); exit; }

$pointerPosition = min(max(($bmi - 15) / 25 * 100, 0), 100);
$progressPercent = min(max(($bmi / 40) * 100, 0), 100);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil BMI Anda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="bg-animation">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="container result-container">
        <div class="header">
            <h1>Hasil BMI Kamu</h1>
        </div>

        <div class="result-hero" style="--result-color: <?php echo $categoryColor; ?>;">
            <div class="circular-progress">
                <svg class="progress-ring" viewBox="0 0 200 200">
                    <circle class="progress-ring-bg" cx="100" cy="100" r="90"></circle>
                    <circle class="progress-ring-fill" cx="100" cy="100" r="90"
                            style="stroke: <?php echo $categoryColor; ?>; stroke-dashoffset: <?php echo 565 - (565 * $progressPercent / 100); ?>;"></circle>
                </svg>
                <div class="progress-content">
                    <div class="bmi-number"><?php echo number_format($bmi, 1); ?></div>
                    <div class="bmi-label">BMI Score</div>
                </div>
            </div>

            <div class="result-category" style="background: <?php echo $categoryColor; ?>;">
                <span><?php echo htmlspecialchars($category); ?></span>
            </div>

            <div class="bmi-scale">
                <div class="scale-bar">
                    <div class="scale-pointer" style="left: <?php echo $pointerPosition; ?>%;">
                        <div class="pointer-dot"></div>
                    </div>
                </div>
                <div class="scale-labels">
                    <span>15</span><span>18.5</span><span>25</span><span>30</span><span>40</span>
                </div>
            </div>
        </div>

        <div class="advice-card">
            <div class="advice-header">
                <div class="advice-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18h6"></path>
                        <path d="M10 22h4"></path>
                        <path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1.45.62 2.84 1.5 3.5.76.76 1.23 1.52 1.41 2.5"></path>
                    </svg>
                </div>
                <h3>Saran untuk Kamu</h3>
            </div>
            <p><?php echo htmlspecialchars($advice); ?></p>
        </div>

        <div class="action-buttons">
            <a href="index.html" class="btn-action btn-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="23 4 23 10 17 10"></polyline>
                    <polyline points="1 20 1 14 7 14"></polyline>
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                </svg>
                <span>Hitung Ulang</span>
            </a>
            <button onclick="copyLink()" class="btn-action btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="18" cy="5" r="3"></circle>
                    <circle cx="6" cy="12" r="3"></circle>
                    <circle cx="18" cy="19" r="3"></circle>
                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                </svg>
                <span>Bagikan</span>
            </button>
        </div>

        <div class="share-card">
            <div class="share-header">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;">
                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                </svg>
                <span>Link Hasil</span>
            </div>
            <div class="share-input-wrapper">
                <input type="text" id="shareLink" readonly value="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
                <button onclick="copyLink()" class="copy-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                    </svg>
                    <span>Copy</span>
                </button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>