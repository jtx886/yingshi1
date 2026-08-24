<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/tmdb.php';
$tmdb = new TMDB();
$db = Database::getInstance();

// Fetch data with caching
$trending = $tmdb->getTrending('all', 'week', 1);
$popularMovies = $tmdb->getPopular('movie', 1);
$popularTv = $tmdb->getPopular('tv', 1);
$topRated = $tmdb->getTopRated('movie', 1);
$nowPlaying = $tmdb->getNowPlaying(1);
$airingToday = $tmdb->getAiringToday(1);

$trendingItems = $trending['results'] ?? [];
$movieItems = $popularMovies['results'] ?? [];
$tvItems = $popularTv['results'] ?? [];
$topItems = $topRated['results'] ?? [];
$nowItems = $nowPlaying['results'] ?? [];
$airingItems = $airingToday['results'] ?? [];

// Hero banner - pick first trending item
$hero = $trendingItems[0] ?? null;

// Favorites map
$favMap = [];
if(isLoggedIn()) {
    $favs = $db->fetchAll("SELECT media_id, media_type FROM favorites WHERE user_id = ?", [$_SESSION['user_id']]);
    foreach($favs as $f) { $favMap[$f['media_type'] . '_' . $f['media_id']] = true; }
}

function cTitle($m) { return isset($m['title']) ? $m['title'] : (isset($m['name']) ? $m['name'] : ''); }
function cYear($m) { $d = isset($m['release_date']) ? $m['release_date'] : (isset($m['first_air_date']) ? $m['first_air_date'] : ''); return $d ? substr($d,0,4) : ''; }
function cRating($m) { return isset($m['vote_average']) ? number_format($m['vote_average'],1) : '0.0'; }
function cType($m) { return isset($m['title']) ? 'movie' : 'tv'; }
function cLabel($m) { return isset($m['title']) ? '电影' : '剧集'; }
?>

<?php if($hero): ?>
<section class="hero-banner" style="background-image: linear-gradient(to right, rgba(15,15,20,0.95) 0%, rgba(15,15,20,0.7) 50%, rgba(15,15,20,0.3) 100%), url('<?php echo $tmdb->getImageUrl($hero['backdrop_path'] ?? '', 'original'); ?>');">
    <div class="container hero-content">
        <div class="hero-tag">热门推荐</div>
        <h1 class="hero-title"><?php echo sanitize(cTitle($hero)); ?></h1>
        <div class="hero-meta">
            <span class="hero-rating"><?php echo icon('star',14); ?> <?php echo cRating($hero); ?></span>
            <span><?php echo cYear($hero); ?></span>
            <span><?php echo cLabel($hero); ?></span>
        </div>
        <p class="hero-desc"><?php echo sanitize(mb_substr($hero['overview'] ?? '', 0, 120)); ?>...</p>
        <div class="hero-actions">
            <a href="play.php?type=<?php echo cType($hero); ?>&id=<?php echo $hero['id']; ?>" class="btn btn-primary btn-lg"><?php echo icon('play',18); ?>立即播放</a>
            <a href="detail.php?type=<?php echo cType($hero); ?>&id=<?php echo $hero['id']; ?>" class="btn btn-secondary btn-lg"><?php echo icon('info',18); ?>详情</a>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="container">
    <!-- 热门推荐 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">热门推荐</h2>
            <a href="category.php?type=movie" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $show = array_slice($trendingItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $mt = cType($m);
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap[$mt . '_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=<?php echo $mt; ?>&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=<?php echo $mt; ?>&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, '<?php echo $mt; ?>', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span><?php echo cLabel($m); ?></span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 正在热映 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">正在热映</h2>
            <a href="category.php?type=movie" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $show = array_slice($nowItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap['movie_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=movie&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=movie&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, 'movie', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span>电影</span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 电影 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">电影</h2>
            <a href="category.php?type=movie" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $show = array_slice($movieItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap['movie_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=movie&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=movie&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, 'movie', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span>电影</span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 电视剧 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">电视剧</h2>
            <a href="category.php?type=tv" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $show = array_slice($tvItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap['tv_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=tv&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=tv&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, 'tv', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span>剧集</span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 动漫 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">动漫</h2>
            <a href="category.php?type=anime" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $animeResult = $tmdb->getByGenre('tv', 16, 1);
            $animeItems = $animeResult['results'] ?? [];
            $show = array_slice($animeItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap['tv_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=tv&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=tv&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, 'tv', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span>动漫</span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 综艺 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">综艺</h2>
            <a href="category.php?type=variety" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $varietyResult = $tmdb->getByGenre('tv', 10764, 1);
            $varietyItems = $varietyResult['results'] ?? [];
            $show = array_slice($varietyItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap['tv_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=tv&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=tv&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, 'tv', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span>综艺</span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 豆瓣高分 -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">高分佳作</h2>
            <a href="category.php?type=movie" class="section-more">查看更多 <?php echo icon('chevron-right',14); ?></a>
        </div>
        <div class="media-grid">
            <?php
            $show = array_slice($topItems, 0, 12);
            foreach($show as $m):
                $mid = $m['id'];
                $poster = $tmdb->getImageUrl($m['poster_path'], 'w342');
                $title = cTitle($m);
                $year = cYear($m);
                $rating = cRating($m);
                $fav = isset($favMap['movie_' . $mid]) ? 'active' : '';
            ?>
            <div class="media-card" onclick="location.href='detail.php?type=movie&id=<?php echo $mid; ?>'">
                <div class="media-poster">
                    <img src="<?php echo $poster; ?>" alt="<?php echo sanitize($title); ?>" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect fill=%22%23252532%22 width=%22200%22 height=%22300%22/></svg>'">
                    <div class="media-poster-overlay">
                        <a href="play.php?type=movie&id=<?php echo $mid; ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()"><?php echo icon('play',14); ?>播放</a>
                    </div>
                    <div class="media-rating"><?php echo icon('star',13); ?><?php echo $rating; ?></div>
                    <button class="media-fav-btn <?php echo $fav; ?>" onclick="event.stopPropagation(); toggleFavorite(this, <?php echo $mid; ?>, 'movie', '<?php echo sanitize($title); ?>', '<?php echo $poster; ?>', '<?php echo $year; ?>')"><?php echo icon('heart',16); ?></button>
                </div>
                <div class="media-info">
                    <div class="media-title"><?php echo sanitize($title); ?></div>
                    <div class="media-sub"><span class="media-year"><?php echo $year; ?></span><span>电影</span></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<!-- 公告弹窗 -->
<div class="announcement-modal" id="announcementModal">
    <div class="announcement-card">
        <div class="announcement-header">
            <div class="announcement-close" onclick="closeAnnouncement(false)"><?php echo icon('close',18); ?></div>
            <div class="announcement-icon"><?php echo icon('bell',28); ?></div>
            <h2 class="announcement-title" id="annTitle"></h2>
        </div>
        <div class="announcement-body" id="annContent"></div>
        <div class="announcement-footer">
            <label class="announcement-dismiss">
                <input type="checkbox" id="annDontShow"> 不再提示此公告
            </label>
            <button class="btn btn-primary" onclick="closeAnnouncement(document.getElementById('annDontShow').checked)">我知道了</button>
        </div>
    </div>
</div>

<script>
(function() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'api/announcement.php?action=get_latest', true);
    xhr.onload = function() {
        try {
            var res = JSON.parse(xhr.responseText);
            if(res.success) {
                document.getElementById('annTitle').textContent = res.title || '公告';
                document.getElementById('annContent').innerHTML = res.content || '';
                setTimeout(function() {
                    document.getElementById('announcementModal').classList.add('active');
                }, 400);
            }
        } catch(e) {}
    };
    xhr.send();
})();
function closeAnnouncement(dontShow) {
    document.getElementById('announcementModal').classList.remove('active');
    if(dontShow) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'api/announcement.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('action=dismiss');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
