<?php
// Get contract address from URL
$contractAddress = isset($_GET['ca']) ? $_GET['ca'] : '';

if (empty($contractAddress) && isset($_GET['redirect'])) {
    $contractAddress = ltrim($_GET['redirect'], '/');
}

// Default values
$tokenName = 'Token';
$tokenSymbol = '???';
$tokenImage = '/pump1.svg';

// Fetch from DexScreener if we have a contract address
if (!empty($contractAddress) && strlen($contractAddress) > 30) {
    $apiUrl = "https://api.dexscreener.com/latest/dex/search?q=" . urlencode($contractAddress);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    if ($response) {
        $data = json_decode($response, true);
        if (isset($data['pairs'][0])) {
            $pair = $data['pairs'][0];
            $tokenName = $pair['baseToken']['name'] ?? 'Token';
            $tokenSymbol = $pair['baseToken']['symbol'] ?? '???';
            $tokenImage = $pair['info']['imageUrl'] ?? '/pump1.svg';
        }
    }
}

// Get current time
$currentTime = date('H:i · j/n/y');

// Build description
$description = $tokenName . "\n\n" .
               $tokenSymbol . "\n\n" .
               $tokenName . " (" . $tokenSymbol . ") - Pump\n\n" .
               "From pump.fun\n" .
               $currentTime;

// Read your HTML file
$html = file_get_contents('../public/index.html');

// Create meta tags
$metaTags = '
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Pump.Fun">
<meta property="og:title" content="Pump.Fun">
<meta property="og:description" content="' . htmlspecialchars($description) . '">
<meta name="twitter:description" content="' . htmlspecialchars($description) . '">
<meta property="og:image" content="' . htmlspecialchars($tokenImage) . '">
<meta name="twitter:image" content="' . htmlspecialchars($tokenImage) . '">
';

// Insert meta tags right after <head>
$html = str_replace('<head>', '<head>' . $metaTags, $html);

echo $html;