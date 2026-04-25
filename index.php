<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kreditrechner</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        input, select { margin: 10px 0; padding: 8px; width: 100%; }
        .slider { width: 100%; }
        .result { margin-top: 20px; padding: 15px; background: #f0f0f0; border-radius: 5px; }
        
        /* Radio-Buttons nebeneinander */
        .radio-group {
            display: flex;
            gap: 20px;
            margin: 10px 0;
            align-items: center;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .radio-group input {
            width: auto;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kreditrechner</h2>
        
        <form method="GET" action="">
            <!-- Kreditbetrag -->
            <label>Kreditbetrag (€):</label>
            <input type="number" name="kredit" step="100" value="<?php echo $_GET['kredit'] ?? 5000; ?>" required>
            
            <!-- Zinssatz als Radio Buttons NEBENEINANDER -->
            <label>Zinssatz:</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="zinssatz" value="4" <?php echo (($_GET['zinssatz'] ?? '4') == '4') ? 'checked' : ''; ?>> 4 %
                </label>
                <label>
                    <input type="radio" name="zinssatz" value="5" <?php echo (($_GET['zinssatz'] ?? '') == '5') ? 'checked' : ''; ?>> 5 %
                </label>
                <label>
                    <input type="radio" name="zinssatz" value="6" <?php echo (($_GET['zinssatz'] ?? '') == '6') ? 'checked' : ''; ?>> 6 %
                </label>
                   <label>
                    <input type="radio" name="zinssatz" value="7" <?php echo (($_GET['zinssatz'] ?? '') == '7') ? 'checked' : ''; ?>> 7 %
                </label>
                   <label>
                    <input type="radio" name="zinssatz" value="8" <?php echo (($_GET['zinssatz'] ?? '') == '8') ? 'checked' : ''; ?>> 8 %
                </label>
                   <label>
                    <input type="radio" name="zinssatz" value="9" <?php echo (($_GET['zinssatz'] ?? '') == '9') ? 'checked' : ''; ?>> 9 %
                </label>
                   <label>
                    <input type="radio" name="zinssatz" value="10" <?php echo (($_GET['zinssatz'] ?? '') == '10') ? 'checked' : ''; ?>> 10 %
                </label>
                   <label>
                    <input type="radio" name="zinssatz" value="11" <?php echo (($_GET['zinssatz'] ?? '') == '11') ? 'checked' : ''; ?>> 11 %
                </label>
                   <label>
                    <input type="radio" name="zinssatz" value="12" <?php echo (($_GET['zinssatz'] ?? '') == '12') ? 'checked' : ''; ?>> 12 %
                </label>
            </div>
            
            <!-- Laufzeit als Slider -->
            <label>Laufzeit (Jahre): <span id="laufzeitWert"><?php echo $_GET['laufzeit'] ?? 5; ?></span></label>
            <input type="range" name="laufzeit" class="slider" min="1" max="10" step="1" 
                   value="<?php echo $_GET['laufzeit'] ?? 5; ?>" 
                   oninput="document.getElementById('laufzeitWert').innerHTML = this.value">
            
            <input type="submit" value="Berechnen">
        </form>
        
        <?php
        if (isset($_GET['kredit']) && isset($_GET['zinssatz']) && isset($_GET['laufzeit'])) {
            $kredit = (float)$_GET['kredit'];
            $zinssatz = (float)$_GET['zinssatz'];
            $laufzeit = (int)$_GET['laufzeit'];
            
            // Zinsen berechnen
            $zinsen = $kredit * ($zinssatz / 100) * $laufzeit;
            $gesamtbetrag = $kredit + $zinsen;
            
            echo '<div class="result">';
            echo '<h3>Ergebnis:</h3>';
            echo 'Zinsen: ' . number_format($zinsen, 2, ',', '.') . ' €<br>';
            echo 'Gesamtbetrag: ' . number_format($gesamtbetrag, 2, ',', '.') . ' €';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
