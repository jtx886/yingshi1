// Hero slider
(function() {
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('.hero-dot');
    if(!slides.length) return;
    var current = 0;
    function goTo(i) {
        slides[current].classList.remove('active');
        dots[current] && dots[current].classList.remove('active');
        current = (i + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current] && dots[current].classList.add('active');
    }
    dots.forEach(function(d, i) {
        d.addEventListener('click', function() { goTo(i); });
    });
    setInterval(function() { goTo(current + 1); }, 6000);
})();

// Toggle favorite
function toggleFavorite(btn, mediaId, mediaType, title, poster, year) {
    btn = btn.closest('.media-fav-btn') || btn;
    var isActive = btn.classList.contains('active');
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/favorite.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) {
            btn.classList.toggle('active');
            showToast(res.message, 'success');
        } else {
            showToast(res.message, 'error');
            if(res.need_login) {
                setTimeout(function(){ window.location.href = 'login.php?need_login=1'; }, 1200);
            }
        }
    };
    var action = isActive ? 'remove' : 'add';
    xhr.send('action=' + action + '&media_id=' + mediaId + '&media_type=' + mediaType +
             '&title=' + encodeURIComponent(title) + '&poster=' + encodeURIComponent(poster) +
             '&year=' + encodeURIComponent(year));
    return false;
}

// Remove from favorite (profile)
function removeFavorite(id, el) {
    if(!confirm('确定移除该收藏吗？')) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/favorite.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) {
            el.closest('.list-row').remove();
            showToast('已移除', 'success');
            checkEmptyFav();
        } else {
            showToast(res.message, 'error');
        }
    };
    xhr.send('action=remove&id=' + id);
}

function checkEmptyFav() {
    var list = document.getElementById('favList');
    if(list && list.querySelectorAll('.list-row').length === 0) {
        list.innerHTML = '<div class="empty-state"><svg class="icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg><div class="empty-state-text">暂无收藏</div><div class="empty-state-desc">去看看喜欢的电影吧~</div></div>';
    }
}

// Remove history
function removeHistory(id, el) {
    if(!confirm('确定删除该观看记录吗？')) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/history.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) {
            el.closest('.list-row').remove();
            showToast('已删除', 'success');
            checkEmptyHist();
        } else {
            showToast(res.message, 'error');
        }
    };
    xhr.send('action=remove&id=' + id);
}

function clearAllHistory() {
    if(!confirm('确定清空所有观看历史吗？')) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/history.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) { location.reload(); }
        else { showToast(res.message, 'error'); }
    };
    xhr.send('action=clear');
}

function checkEmptyHist() {
    var list = document.getElementById('histList');
    if(list && list.querySelectorAll('.list-row').length === 0) {
        list.innerHTML = '<div class="empty-state"><svg class="icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><polyline points="12,7 12,12 15,14"/></svg><div class="empty-state-text">暂无观看记录</div><div class="empty-state-desc">看几部电影留下足迹吧~</div></div>';
    }
}

// Tabs (profile etc)
function switchTab(btn, tabName) {
    var parent = btn.closest('.tabs-wrap');
    parent.querySelectorAll('.tab-item').forEach(function(t){t.classList.remove('active');});
    btn.classList.add('active');
    parent.querySelectorAll('.tab-content').forEach(function(c){c.classList.remove('active');});
    var target = document.getElementById('tab-' + tabName);
    if(target) target.classList.add('active');
    if(history.replaceState) {
        var url = new URL(window.location);
        url.searchParams.set('tab', tabName);
        history.replaceState(null, '', url);
    }
}

// Feedback
function toggleReplyForm(btn, fid) {
    var form = document.getElementById('reply-form-' + fid);
    form.classList.toggle('active');
    btn.innerHTML = form.classList.contains('active') ? '取消回复' : '回复';
}

function submitReply(fid) {
    var txt = document.getElementById('reply-text-' + fid);
    var content = txt.value.trim();
    if(!content) { showToast('请输入回复内容', 'error'); return; }
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/feedback.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) { showToast(res.message, 'success'); setTimeout(function(){location.reload();}, 800); }
        else { showToast(res.message, 'error'); if(res.need_login) setTimeout(function(){window.location='login.php?need_login=1';},1200); }
    };
    xhr.send('action=reply&feedback_id=' + fid + '&content=' + encodeURIComponent(content));
}

function toggleLike(btn, fid) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/feedback.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) {
            btn.classList.toggle('liked');
            btn.querySelector('.count').textContent = res.count;
        } else {
            showToast(res.message, 'error');
            if(res.need_login) setTimeout(function(){window.location='login.php?need_login=1';},1200);
        }
    };
    xhr.send('action=like&feedback_id=' + fid);
}

function toggleAllReplies(btn, fid) {
    var shortList = document.getElementById('replies-short-' + fid);
    var fullList = document.getElementById('replies-full-' + fid);
    if(!shortList || !fullList) return;
    var isExpanded = fullList.style.display !== 'none';
    if(isExpanded) {
        // collapse: show short, hide full
        shortList.style.display = '';
        fullList.style.display = 'none';
        btn.innerHTML = '展开全部回复（共 ' + (document.querySelectorAll('#replies-full-' + fid + ' .reply-item').length) + ' 条）';
    } else {
        // expand: hide short, show full
        shortList.style.display = 'none';
        fullList.style.display = '';
        btn.innerHTML = '收起回复';
    }
}

function toggleReplies(btn, fid) {
    // Keep backward compat
    toggleAllReplies(btn, fid);
}

// Detail: select season
function selectSeason(btn, seasonNum, tvId) {
    btn.parentElement.querySelectorAll('.season-tab').forEach(function(t){t.classList.remove('active');});
    btn.classList.add('active');
    var loading = document.getElementById('episodes-loading');
    if(loading) loading.style.display = 'block';
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'api/season.php?id=' + tvId + '&season=' + seasonNum, true);
    xhr.onload = function() {
        if(loading) loading.style.display = 'none';
        try {
            var res = JSON.parse(xhr.responseText);
            if(res.success) {
                // Update episodes
                var epContainer = document.getElementById('season-episodes');
                if(epContainer) epContainer.innerHTML = res.episodes_html;
                // Update poster
                var posterImg = document.getElementById('detail-poster-img');
                if(posterImg && res.poster) {
                    posterImg.src = res.poster;
                }
                // Update rating
                var ratingEl = document.getElementById('detail-rating-val');
                if(ratingEl && res.rating) {
                    ratingEl.textContent = res.rating;
                }
                // Update overview
                var overviewEl = document.getElementById('detail-overview-text');
                if(overviewEl && res.overview) {
                    overviewEl.textContent = res.overview;
                }
                // Update season name in title if element exists
                var seasonTitle = document.getElementById('current-season-name');
                if(seasonTitle && res.name) {
                    seasonTitle.textContent = res.name;
                }
            } else {
                var epContainer = document.getElementById('season-episodes');
                if(epContainer) epContainer.innerHTML = '<div style="text-align:center;padding:40px;color:var(--text-muted);">加载失败，请重试</div>';
            }
        } catch(e) {
            var epContainer = document.getElementById('season-episodes');
            if(epContainer) epContainer.innerHTML = xhr.responseText;
        }
    };
    xhr.onerror = function() {
        if(loading) loading.style.display = 'none';
    };
    xhr.send();
}

// Avatar upload
function uploadAvatar() {
    var inp = document.createElement('input');
    inp.type = 'file';
    inp.accept = 'image/*';
    inp.onchange = function() {
        if(!inp.files[0]) return;
        if(inp.files[0].size > 5 * 1024 * 1024) { showToast('图片不能大于5MB', 'error'); return; }
        var fd = new FormData();
        fd.append('avatar', inp.files[0]);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'api/avatar.php', true);
        xhr.onload = function() {
            var res = JSON.parse(xhr.responseText);
            if(res.success) { showToast('头像已更新', 'success'); setTimeout(function(){location.reload();}, 800); }
            else { showToast(res.message, 'error'); }
        };
        xhr.send(fd);
    };
    inp.click();
}

// Watch progress
var watchTimer = null;
function startWatchTimer(historyId) {
    if(!historyId) return;
    watchTimer = setInterval(function() {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'api/history.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('action=update_seconds&id=' + historyId);
    }, 10000);
}

// Category filter
function filterCategory(el, type, genreId) {
    el.parentElement.querySelectorAll('.cat-tab').forEach(function(t){t.classList.remove('active');});
    el.classList.add('active');
    var grid = document.getElementById('mediaGrid');
    grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted)">加载中...</div>';
    var url = 'api/category.php?type=' + type + (genreId ? '&genre=' + genreId : '');
    var xhr = new XMLHttpRequest();
    xhr.open('GET', url, true);
    xhr.onload = function() { grid.innerHTML = xhr.responseText; };
    xhr.send();
}

// Admin: user ban
function banUser(userId) {
    var reason = prompt('请输入封禁原因：', '违反社区规则');
    if(reason === null) return;
    var days = prompt('请输入封禁天数（0为永久）：', '7');
    if(days === null) return;
    days = parseInt(days) || 0;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'admin/api/users.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) { showToast(res.message, 'success'); setTimeout(function(){location.reload();}, 800); }
        else { showToast(res.message, 'error'); }
    };
    xhr.send('action=ban&user_id=' + userId + '&reason=' + encodeURIComponent(reason) + '&days=' + days);
}

function unbanUser(userId) {
    if(!confirm('确定解封该用户吗？')) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'admin/api/users.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        if(res.success) { showToast(res.message, 'success'); setTimeout(function(){location.reload();}, 800); }
        else { showToast(res.message, 'error'); }
    };
    xhr.send('action=unban&user_id=' + userId);
}

function sendUserMail(userId) {
    var subject = prompt('请输入邮件标题：');
    if(!subject) return;
    var content = prompt('请输入邮件内容（支持HTML）：');
    if(!content) return;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'admin/api/users.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var res = JSON.parse(xhr.responseText);
        showToast(res.message, res.success ? 'success' : 'error');
    };
    xhr.send('action=send_mail&user_id=' + userId + '&subject=' + encodeURIComponent(subject) + '&content=' + encodeURIComponent(content));
}

// Toast system
function showToast(message, type) {
    type = type || "info";
    var container = document.getElementById("toastContainer");
    if(!container) {
        container = document.createElement("div");
        container.id = "toastContainer";
        container.className = "toast-container";
        document.body.appendChild(container);
    }
    var toast = document.createElement("div");
    toast.className = "toast " + type;
    var iconSvg = "";
    if(type === "success") {
        iconSvg = "<svg class=\"icon\" width=\"18\" height=\"18\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\" style=\"color:var(--success);flex-shrink:0;\"><polyline points=\"20,6 9,17 4,12\"/></svg>";
    } else if(type === "error") {
        iconSvg = "<svg class=\"icon\" width=\"18\" height=\"18\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\" style=\"color:var(--danger);flex-shrink:0;\"><line x1=\"18\" y1=\"6\" x2=\"6\" y2=\"18\"/><line x1=\"6\" y1=\"6\" x2=\"18\" y2=\"18\"/></svg>";
    } else if(type === "warning") {
        iconSvg = "<svg class=\"icon\" width=\"18\" height=\"18\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\" style=\"color:var(--warning);flex-shrink:0;\"><path d=\"M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z\"/><line x1=\"12\" y1=\"9\" x2=\"12\" y2=\"13\"/><line x1=\"12\" y1=\"17\" x2=\"12.01\" y2=\"17\"/></svg>";
    } else {
        iconSvg = "<svg class=\"icon\" width=\"18\" height=\"18\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\" style=\"color:var(--info);flex-shrink:0;\"><circle cx=\"12\" cy=\"12\" r=\"10\"/><line x1=\"12\" y1=\"16\" x2=\"12\" y2=\"12\"/><line x1=\"12\" y1=\"8\" x2=\"12.01\" y2=\"8\"/></svg>";
    }
    toast.innerHTML = iconSvg + "<span>" + message + "</span>";
    container.appendChild(toast);
    setTimeout(function() {
        toast.style.animation = "toastOut 0.25s ease forwards";
        setTimeout(function() { toast.remove(); }, 250);
    }, 2800);
}

