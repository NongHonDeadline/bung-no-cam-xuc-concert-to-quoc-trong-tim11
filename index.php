<?php
// ===== CONFIG =====
$originalLink = "https://nhandan.vn/bung-no-cam-xuc-concert-to-quoc-trong-tim-post899832.html"; // <-- thay link gốc của bạn
$shopeeLink   = "https://s.shopee.vn/3LGYNmTMGH"; // <-- thay link affiliate Shopee của bạn
$bannerImage  = "https://cf.shopee.vn/file/vn-11134258-7ra0g-m7uqe24brygj5f"; // <-- ảnh banner (fallback nếu không lấy được ảnh gốc)
$popupExpireSeconds = 600; // 600 giây = 10 phút
// ====================

// hàm fetch với curl fallback
function fetch_url($url) {
    $opts = [
        "http" => ["timeout"=>10, "user_agent"=>"Mozilla/5.0 (compatible)"]
    ];
    if (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create($opts);
        $html = @file_get_contents($url, false, $ctx);
        if ($html !== false) return $html;
    }
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (compatible)");
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $html = curl_exec($ch);
        curl_close($ch);
        if ($html !== false) return $html;
    }
    return false;
}

// resolve relative URL -> absolute
function resolve_url($base, $rel) {
    // if already absolute
    if (parse_url($rel, PHP_URL_SCHEME) != '') return $rel;
    if ($rel[0] == '#' || $rel[0] == '?') return $base.$rel;
    $base_parts = parse_url($base);
    $scheme = $base_parts['scheme'] ?? 'http';
    $host = $base_parts['host'] ?? '';
    $port = isset($base_parts['port']) ? ':' . $base_parts['port'] : '';
    $path = $base_parts['path'] ?? '/';
    // remove filename
    $path = preg_replace('#/[^/]*$#', '/', $path);
    if ($rel[0] == '/') {
        $path = $rel;
    } else {
        $path = $path . $rel;
    }
    // normalize ../ and ./
    $segments = explode('/', $path);
    $resolved = [];
    foreach ($segments as $seg) {
        if ($seg === '' || $seg === '.') continue;
        if ($seg === '..') { array_pop($resolved); }
        else $resolved[] = $seg;
    }
    $finalPath = '/' . implode('/', $resolved);
    return $scheme . '://' . $host . $port . $finalPath;
}

// cố gắng lấy og:image hoặc ảnh đầu tiên
$ogImage = $bannerImage;
$html = fetch_url($originalLink);
if ($html !== false) {
    // tìm og:image
    if (preg_match('/<meta[^>]*property=["\']og:image["\'][^>]*content=["\']([^"\']+)["\']/i', $html, $m)) {
        $img = trim($m[1]);
        $ogImage = resolve_url($originalLink, $img);
    } elseif (preg_match('/<meta[^>]*name=["\']twitter:image["\'][^>]*content=["\']([^"\']+)["\']/i', $html, $m2)) {
        $img = trim($m2[1]);
        $ogImage = resolve_url($originalLink, $img);
    } elseif (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $m3)) {
        $img = trim($m3[1]);
        $ogImage = resolve_url($originalLink, $img);
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>bung-no-cam-xuc-concert-to-quoc-trong-tim</title>

<!-- Open Graph - server-rendered cho Facebook -->
<meta property="og:title" content="Tiêu đề (tự động lấy từ link gốc)" />
<meta property="og:description" content="Mô tả ngắn (tự động lấy từ link gốc nếu có)"/>
<meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES); ?>" />
<meta property="og:url" content="<?php echo htmlspecialchars($originalLink, ENT_QUOTES); ?>" />
<meta property="og:type" content="website" />

<style>
/* Reset cơ bản */
*{box-sizing:border-box}
html,body{height:100%;margin:0;font-family:Inter, Roboto, Arial, sans-serif;background:#f5f6f8}

/* iframe nội dung gốc */
#mainFrame{
    width:100%;
    height:100vh;
    border:0;
    display:block;
}

/* overlay nền mờ */
#overlay{
    position:fixed;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.45);
    display:flex;align-items:center;justify-content:center;z-index:9999;backdrop-filter: blur(2px);
}

/* banner container */
#banner {
    position:relative;
    width: min(920px, 94%);
    max-width: 920px;
    border-radius:14px;
    background: linear-gradient(180deg,#fff 0%, #fff 100%);
    box-shadow: 0 20px 50px rgba(2,6,23,0.25);
    overflow:hidden;
    transform: translateY(-8px) scale(0.98);
    animation: bannerIn 360ms cubic-bezier(.2,.9,.3,1) forwards;
}

/* image inside */
#banner img {
    width:100%;
    display:block;
    height:auto;
    vertical-align:middle;
}

/* close button (big, clear) */
#btnClose {
    position:absolute;
    right:14px;
    top:14px;
    width:52px;height:52px;border-radius:50%;
    background:#ff3b30;color:#fff;border:0;font-size:28px;
    display:flex;align-items:center;justify-content:center;cursor:pointer;
    box-shadow: 0 8px 18px rgba(0,0,0,0.25);
    transition: transform .12s ease, background .12s ease;
}
#btnClose:hover{ transform: scale(1.08); background:#e0312a; }

/* mobile friendly padding */
@media (max-width:480px){
    #btnClose{ width:48px;height:48px;font-size:26px; right:10px; top:10px;}
    #banner{ border-radius:10px;}
}

/* animation */
@keyframes bannerIn {
    from { transform: translateY(-12px) scale(.96); opacity:0; }
    to { transform: translateY(0) scale(1); opacity:1; }
}
</style>
</head>
<body>

<!-- iframe hiển thị nội dung gốc -->
<iframe id="mainFrame" src="<?php echo htmlspecialchars($originalLink, ENT_QUOTES); ?>" loading="eager"></iframe>

<!-- popup overlay (ẩn mặc định bằng js nếu không cần) -->
<div id="overlay" style="display:none;">
    <div id="banner" role="dialog" aria-label="Ưu đãi Shopee">
        <button id="btnClose" aria-label="Mở Shopee và đóng banner">&times;</button>
        <a id="bannerLink" href="<?php echo htmlspecialchars($shopeeLink, ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer">
            <img id="bannerImg" src="<?php echo htmlspecialchars($bannerImage, ENT_QUOTES); ?>" alt="bung-no-cam-xuc-concert-to-quoc-trong-tim">
        </a>
    </div>
</div>

<script>
// ====== Cấu hình client (phù hợp với PHP config trên) ======
const POPUP_KEY = 'banner_hidden_until';
const POPUP_EXPIRE_SECONDS = <?php echo (int)$popupExpireSeconds; ?>; // 600 = 10 phút
const overlay = document.getElementById('overlay');
const btnClose = document.getElementById('btnClose');

// Hiển thị banner nếu cần
function shouldShowBanner() {
    try {
        const v = localStorage.getItem(POPUP_KEY);
        if (!v) return true;
        const until = parseInt(v, 10);
        if (isNaN(until)) return true;
        return Date.now() > until;
    } catch (e) { return true; }
}
function showBanner() { overlay.style.display = 'flex'; document.body.style.overflow = 'hidden'; }
function hideBanner() { overlay.style.display = 'none'; document.body.style.overflow = ''; }

// Kiểm tra và hiển thị lúc load
if (shouldShowBanner()) {
    // hiển thị banner
    showBanner();
} else {
    hideBanner();
}

// Khi bấm nút X: ẩn ngay, lưu timestamp, mở Shopee trong tab mới
btnClose.addEventListener('click', function(e){
    e.preventDefault();
    try {
        const until = Date.now() + POPUP_EXPIRE_SECONDS * 1000;
        localStorage.setItem(POPUP_KEY, until.toString());
    } catch (err) {}
    hideBanner();
    // mở Shopee ở tab mới (an toàn)
    const shopeeHref = document.getElementById('bannerLink').href;
    window.open(shopeeHref, '_blank', 'noopener');
});

// Khi quay lại trang (back) trình duyệt có thể dùng cache; dùng pageshow để re-check
window.addEventListener('pageshow', function(e){
    if (shouldShowBanner()) {
        showBanner();
    } else {
        hideBanner();
    }
});
</script>

</body>
</html>
