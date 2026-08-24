<?php
require_once __DIR__ . '/functions.php';
class TMDB {
    private $apiKey;
    private $lang;
    private $baseUrl = 'https://api.themoviedb.org/3';
    private $db;
    private $cacheEnabled = true;
    private $cacheTTL = 86400; // 24 hours

    public function __construct() {
        $this->apiKey = TMDB_API_KEY;
        $this->lang = TMDB_LANG;
        $this->db = Database::getInstance();
        $this->initCacheTable();
    }

    private function initCacheTable() {
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS media_cache (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                cache_key TEXT UNIQUE NOT NULL,
                data TEXT NOT NULL,
                created_at INTEGER NOT NULL,
                expires_at INTEGER NOT NULL
            )");
            $this->db->exec("CREATE INDEX IF NOT EXISTS idx_cache_key ON media_cache(cache_key)");
            $this->db->exec("CREATE INDEX IF NOT EXISTS idx_cache_expires ON media_cache(expires_at)");
        } catch(Exception $e) {
            $this->cacheEnabled = false;
        }
    }

    private function getCache($key) {
        if(!$this->cacheEnabled) return null;
        try {
            $row = $this->db->fetchOne("SELECT data, expires_at FROM media_cache WHERE cache_key = ?", [$key]);
            if($row && $row['expires_at'] > time()) {
                return json_decode($row['data'], true);
            }
            if($row) {
                $this->db->delete('media_cache', 'cache_key = ?', [$key]);
            }
        } catch(Exception $e) {}
        return null;
    }

    private function setCache($key, $data) {
        if(!$this->cacheEnabled || !$data) return;
        try {
            $json = json_encode($data, JSON_UNESCAPED_UNICODE);
            $now = time();
            $expires = $now + $this->cacheTTL;
            $this->db->exec("INSERT OR REPLACE INTO media_cache (cache_key, data, created_at, expires_at) VALUES (?, ?, ?, ?)",
                [$key, $json, $now, $expires]);
        } catch(Exception $e) {}
    }

    private function request($endpoint, $params = []) {
        $params['api_key'] = $this->apiKey;
        $params['language'] = $this->lang;
        ksort($params);
        $cacheKey = md5($endpoint . '?' . http_build_query($params));

        $cached = $this->getCache($cacheKey);
        if($cached !== null) return $cached;

        $url = $this->baseUrl . $endpoint . '?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 JayMovies');
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip,deflate');

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if($httpCode !== 200 || !$response) {
            return null;
        }

        $data = json_decode($response, true);
        if($data) {
            $this->setCache($cacheKey, $data);
        }
        return $data;
    }

    public function getTrending($mediaType = 'all', $time = 'week', $page = 1) {
        return $this->request("/trending/$mediaType/$time", ['page' => $page]);
    }
    public function getPopular($mediaType = 'movie', $page = 1) {
        return $this->request("/$mediaType/popular", ['page' => $page]);
    }
    public function getTopRated($mediaType = 'movie', $page = 1) {
        return $this->request("/$mediaType/top_rated", ['page' => $page]);
    }
    public function getNowPlaying($page = 1) {
        return $this->request("/movie/now_playing", ['page' => $page]);
    }
    public function getAiringToday($page = 1) {
        return $this->request("/tv/airing_today", ['page' => $page]);
    }
    public function getOnTheAir($page = 1) {
        return $this->request("/tv/on_the_air", ['page' => $page]);
    }
    public function getDetails($mediaType, $id) {
        $result = $this->request("/$mediaType/$id");
        if($mediaType == 'movie') {
            $credits = $this->request("/movie/$id/credits");
            $result['credits'] = $credits;
            $videos = $this->request("/movie/$id/videos");
            $result['videos'] = $videos;
        } else {
            $credits = $this->request("/tv/$id/aggregate_credits");
            $result['credits'] = $credits;
            $videos = $this->request("/tv/$id/videos");
            $result['videos'] = $videos;
        }
        return $result;
    }
    public function getSeasonDetails($tvId, $seasonNumber) {
        return $this->request("/tv/$tvId/season/$seasonNumber");
    }
    public function getEpisodeDetails($tvId, $seasonNumber, $episodeNumber) {
        return $this->request("/tv/$tvId/season/$seasonNumber/episode/$episodeNumber");
    }
    public function search($query, $page = 1) {
        return $this->request('/search/multi', ['query' => $query, 'page' => $page]);
    }
    public function getByGenre($mediaType, $genreId, $page = 1) {
        return $this->request("/discover/$mediaType", [
            'with_genres' => $genreId,
            'sort_by' => 'popularity.desc',
            'page' => $page
        ]);
    }
    public function getGenres($mediaType) {
        $result = $this->request("/genre/$mediaType/list");
        return isset($result['genres']) ? $result['genres'] : [];
    }
    public function getImageUrl($path, $size = 'w500') {
        if(!$path) return '';
        return TMDB_IMG_URL . $size . $path;
    }
    public function getExternalIds($mediaType, $id) {
        return $this->request("/$mediaType/$id/external_ids");
    }
    public function clearCache() {
        try {
            $this->db->exec("DELETE FROM media_cache");
            return true;
        } catch(Exception $e) {
            return false;
        }
    }
}
?>
