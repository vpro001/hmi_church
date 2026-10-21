</main>
    </div>
</div>

<!-- Sidebar overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script src="<?= h(asset('vendor/bootstrap/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= h(asset('admin/js/admin.js')) ?>"></script>
<script>
(function() {
    function applyStats(data) {
        if (!data || data.error) return;

        function setBadge(id, count, singularLabel, pluralLabel) {
            var el = document.getElementById(id);
            if (!el) return;
            var num = parseInt(count, 10) || 0;
            el.textContent = num;
            el.title = num + ' ' + (num === 1 ? singularLabel : pluralLabel);
            if (num >= 10) {
                el.classList.add('wide-badge');
            } else {
                el.classList.remove('wide-badge');
            }
            if (num === 0) {
                el.classList.add('is-zero');
            } else {
                el.classList.remove('is-zero');
            }
        }

        setBadge('productCount', data.products, 'Active Product', 'Active Products');
        setBadge('pendingOrders', data.pendingOrders, 'Pending Order', 'Pending Orders');
        setBadge('unreadSubmissions', data.unreadSubmissions, 'Unread Submission', 'Unread Submissions');

        var liveEl = document.getElementById('liveStreamIndicator');
        if (liveEl) {
            if (data.isLive) {
                liveEl.classList.remove('d-none');
                liveEl.classList.add('is-live');
                liveEl.title = 'Broadcasting Live Now';
            } else {
                liveEl.classList.add('d-none');
                liveEl.classList.remove('is-live');
                liveEl.title = 'Offline';
            }
        }
    }

    function refreshStats() {
        fetch('<?= h(url('admin/actions/stats.php')) ?>')
            .then(function(r) { return r.json(); })
            .then(applyStats)
            .catch(function(err) { console.debug('Stats fetch notice:', err); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', refreshStats);
    } else {
        refreshStats();
    }
})();
</script>
</body>
</html>