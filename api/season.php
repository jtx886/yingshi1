<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/tmdb.php';
header('Content-Type: application/json');

$mediaId = intval($_GET['id'] ?? 0);
$seasonNum = intval($_GET['season'] ?? 1);
if(!$mediaId) { echo json_encode(['success'=>false,'message'=>'参数错误']); exit; }

$tmdb = new TMDB();

// Fetch full TV show details to get season info
$showDetail = $tmdb->getDetails('tv', $mediaId);
if(!$showDetail) { echo json_encode(['success'=>false,'message'=>'获取剧集信息失败']); exit; }

// Find the specific season
$targetSeason = null;
if(!empty($showDetail['seasons'])) {
    foreach($showDetail['seasons'] as $s) {
        if($s['season_number'] == $seasonNum) {
            $targetSeason = $s;
            break;
        }
    }
}

// Fetch season details (includes episodes, poster, vote_average, overview)
$seasonDetail = $tmdb->getSeasonDetails($mediaId, $seasonNum);

$seasonPoster = '';
$seasonRating = '0.0';
$seasonOverview = '';
$seasonName = '第' . $seasonNum . '季';
$episodeCount = 0;

if($seasonDetail) {
    $seasonPoster = $seasonDetail['poster_path'] ?? ($targetSeason['poster_path'] ?? '');
    $seasonRating = isset($seasonDetail['vote_average']) ? number_format($seasonDetail['vote_average'], 1) : '0.0';
    $seasonOverview = $seasonDetail['overview'] ?? '';
    $seasonName = $seasonDetail['name'] ?? ('第' . $seasonNum . '季');
    $episodes = $seasonDetail['episodes'] ?? [];
    $episodeCount = count($episodes);
} else {
    $episodes = [];
    if($targetSeason) {
        $seasonPoster = $targetSeason['poster_path'] ?? '';
        $seasonRating = isset($targetSeason['vote_average']) ? number_format($targetSeason['vote_average'], 1) : '0.0';
        $seasonOverview = $targetSeason['overview'] ?? '';
        $seasonName = $targetSeason['name'] ?? ('第' . $seasonNum . '季');
        $episodeCount = $targetSeason['episode_count'] ?? 0;
    }
}

// If season overview is empty, fall back to show overview
if(empty($seasonOverview)) {
    $seasonOverview = $showDetail['overview'] ?? '';
}

// Build episodes HTML
$episodesHtml = '';
if(!empty($episodes)) {
    foreach($episodes as $ep) {
        $epNum = $ep['episode_number'] ?? 0;
        $epName = $ep['name'] ?? ('第' . $epNum . '集');
        $epStill = $tmdb->getImageUrl($ep['still_path'] ?? '', 'w300');
        $epRating = isset($ep['vote_average']) ? number_format($ep['vote_average'], 1) : '0.0';
        $epDate = $ep['air_date'] ?? '';
        $epDesc = mb_substr($ep['overview'] ?? '', 0, 80);
        $episodesHtml .= '
        <div class="episode-item" onclick="location.href=\'play.php?type=tv&id=' . $mediaId . '&season=' . $seasonNum . '&episode=' . $epNum . '\'">
            <div class="episode-num">' . $epNum . '</div>
            <div class="episode-thumb">';
        if($epStill) {
            $episodesHtml .= '<img src="' . $epStill . '" alt="' . htmlspecialchars($epName) . '" onerror="this.style.display=\'none\'">';
        }
        $episodesHtml .= '</div>
            <div class="episode-info">
                <div class="episode-title">' . htmlspecialchars($epName) . '</div>
                <div class="episode-meta">';
        if($epDate) $episodesHtml .= '<span>' . $epDate . '</span>';
        $episodesHtml .= '<span>评分 ' . $epRating . '</span></div>';
        if($epDesc) $episodesHtml .= '<div class="episode-desc">' . htmlspecialchars($epDesc) . '...</div>';
        $episodesHtml .= '</div>
        </div>';
    }
} else {
    // Generate placeholder episodes if no episode data
    for($i = 1; $i <= max($episodeCount, 1); $i++) {
        $episodesHtml .= '
        <div class="episode-item" onclick="location.href=\'play.php?type=tv&id=' . $mediaId . '&season=' . $seasonNum . '&episode=' . $i . '\'">
            <div class="episode-num">' . $i . '</div>
            <div class="episode-thumb"></div>
            <div class="episode-info">
                <div class="episode-title">第' . $i . '集</div>
                <div class="episode-meta"><span>点击播放</span></div>
            </div>
        </div>';
    }
}

echo json_encode([
    'success' => true,
    'poster' => $tmdb->getImageUrl($seasonPoster, 'w342'),
    'rating' => $seasonRating,
    'overview' => $seasonOverview,
    'name' => $seasonName,
    'episode_count' => $episodeCount,
    'episodes_html' => $episodesHtml
]);
?>
