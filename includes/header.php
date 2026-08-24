<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/config.php';
if(session_status() == PHP_SESSION_NONE) session_start();
$currentPage = basename($_SERVER['PHP_SELF']);
$themeColor = getThemeColor();
function icon($name, $size = 18) {
    $icons = [
        'home' => '<path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7h-6v7H4a1 1 0 0 1-1-1V9.5z"/>',
        'play' => '<polygon points="6,4 20,12 6,20" fill="currentColor" stroke="none"/>',
        'plus' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'heart' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'star' => '<polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26" fill="currentColor" stroke="none"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><polyline points="12,7 12,12 15,14"/>',
        'bell' => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        'trash' => '<polyline points="3,6 5,6 21,6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'edit' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'like' => '<path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/>',
        'reply' => '<polyline points="9,17 4,12 9,7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/>',
        'close' => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'menu' => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'chevron-right' => '<polyline points="9,18 15,12 9,6"/>',
        'chevron-left' => '<polyline points="15,18 9,12 15,6"/>',
        'chevron-down' => '<polyline points="6,9 12,15 18,9"/>',
        'chevron-up' => '<polyline points="18,15 12,9 6,15"/>',
        'movie' => '<rect x="2" y="3" width="20" height="18" rx="2"/><line x1="7" y1="3" x2="7" y2="21"/><line x1="17" y1="3" x2="17" y2="21"/><line x1="2" y1="9" x2="22" y2="9"/><line x1="2" y1="15" x2="22" y2="15"/>',
        'tv' => '<rect x="2" y="4" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="18" x2="12" y2="21"/>',
        'flame' => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
        'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/>',
        'lock' => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'eye' => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off' => '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>',
        'filter' => '<polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'share' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'bookmark' => '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>',
        'check' => '<polyline points="20,6 9,17 4,12"/>',
        'camera' => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
        'info' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'alert' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'list' => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
        'send' => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22,2 15,22 11,13 2,9 22,2"/>',
        'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'dashboard' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>',
        'palette' => '<circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>',
        'arrow-left' => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12,19 5,12 12,5"/>',
        'arrow-right' => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/>',
    ];
    $path = $icons[$name] ?? '';
    return '<svg class="icon icon-' . $name . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">' . $path . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Jay影视 - 高清影视在线观看'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>:root { --primary: <?php echo $themeColor; ?>; --primary-dark: <?php echo adjustColor($themeColor, -15); ?>; --primary-light: <?php echo adjustColor($themeColor, 20); ?>; }</style>
</head>
<body>
<header class="header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 3l14 9-14 9V3z" fill="currentColor"/>
                </svg>
            </div>
            <span>Jay影视</span>
        </a>
        <nav class="nav">
            <a href="index.php" class="nav-link <?php echo $currentPage=='index.php'?'active':''; ?>">首页</a>
            <a href="category.php?type=movie" class="nav-link <?php echo ($currentPage=='category.php'&&($_GET['type']??'')=='movie')?'active':''; ?>">电影</a>
            <a href="category.php?type=tv" class="nav-link <?php echo ($currentPage=='category.php'&&($_GET['type']??'')=='tv')?'active':''; ?>">电视剧</a>
            <a href="category.php?type=anime" class="nav-link <?php echo ($currentPage=='category.php'&&($_GET['type']??'')=='anime')?'active':''; ?>">动漫</a>
            <a href="category.php?type=variety" class="nav-link <?php echo ($currentPage=='category.php'&&($_GET['type']??'')=='variety')?'active':''; ?>">综艺</a>
            <a href="feedback.php" class="nav-link <?php echo $currentPage=='feedback.php'?'active':''; ?>">反馈</a>
        </nav>
        <div class="header-actions">
            <div class="search-box">
                <span class="search-icon"><?php echo icon('search', 16); ?></span>
                <input type="text" class="search-input" placeholder="搜索影视..." onkeypress="if(event.key==='Enter')doSearch(this.value)">
            </div>
            <?php if(isLoggedIn()): ?>
            <div class="dropdown" id="userDropdown">
                <div class="user-avatar" onclick="toggleDropdown('userDropdown')">
                    <?php if(!empty($_SESSION['avatar'])): ?>
                    <img src="<?php echo $_SESSION['avatar']; ?>" alt="avatar">
                    <?php else: ?>
                    <?php echo mb_substr($_SESSION['username'],0,1); ?>
                    <?php endif; ?>
                </div>
                <div class="dropdown-menu">
                    <a href="profile.php" class="dropdown-item"><?php echo icon('user',16); ?> 个人中心</a>
                    <a href="profile.php?tab=favorites" class="dropdown-item"><?php echo icon('heart',16); ?> 我的收藏</a>
                    <a href="profile.php?tab=history" class="dropdown-item"><?php echo icon('clock',16); ?> 观看历史</a>
                    <div class="dropdown-divider"></div>
                    <?php if(isAdmin()): ?>
                    <a href="admin/index.php" class="dropdown-item"><?php echo icon('settings',16); ?> 管理后台</a>
                    <div class="dropdown-divider"></div>
                    <?php endif; ?>
                    <a href="logout.php" class="dropdown-item"><?php echo icon('logout',16); ?> 退出登录</a>
                </div>
            </div>
            <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-sm"><?php echo icon('user',14); ?>登录</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<nav class="mobile-nav">
    <a href="index.php" class="mobile-nav-item <?php echo $currentPage=='index.php'?'active':''; ?>"><?php echo icon('home',20); ?><span>首页</span></a>
    <a href="category.php?type=movie" class="mobile-nav-item <?php echo ($currentPage=='category.php'&&($_GET['type']??'')=='movie')?'active':''; ?>"><?php echo icon('movie',20); ?><span>电影</span></a>
    <a href="category.php?type=tv" class="mobile-nav-item <?php echo ($currentPage=='category.php'&&($_GET['type']??'')=='tv')?'active':''; ?>"><?php echo icon('tv',20); ?><span>剧集</span></a>
    <a href="category.php?type=anime" class="mobile-nav-item"><?php echo icon('grid',20); ?><span>分类</span></a>
    <a href="<?php echo isLoggedIn()?'profile.php':'login.php'; ?>" class="mobile-nav-item"><?php echo icon('user',20); ?><span>我的</span></a>
</nav>
<script>
function toggleDropdown(id) {
    var d = document.getElementById(id);
    d.classList.toggle('active');
}
document.addEventListener('click', function(e) {
    if(!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown.active').forEach(function(d){d.classList.remove('active');});
    }
});
function doSearch(q) {
    if(q.trim()) location.href = 'search.php?q=' + encodeURIComponent(q);
}
</script>
