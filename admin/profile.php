<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — Crochet Blooms Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="admin-main">
            <div class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle" onclick="document.getElementById('adminSidebar').classList.toggle('collapsed')">
                    <i class="bi bi-list"></i>
                </button>
                <div class="admin-topbar-title">My Profile</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">
                <div class="profile-layout">

                    <!-- Left Sidebar -->
                    <div class="profile-sidebar">
                        <div class="profile-avatar-wrap">
                            <div class="profile-avatar-container" onclick="document.getElementById('avatarInput').click()" title="Click to change avatar">
                                <img id="avatarImg" src="" alt="Avatar" class="profile-avatar-img" style="display:none;">
                                <div id="avatarInitials" class="profile-avatar-initials">--</div>
                                <div class="profile-avatar-overlay">
                                    <i class="bi bi-camera"></i>
                                </div>
                            </div>
                            <input type="file" id="avatarInput" accept="image/*" style="display:none;" onchange="uploadAvatar(this)">
                        </div>

                        <div id="profileName" class="profile-sidebar-name">Loading...</div>
                        <div class="profile-sidebar-role">Administrator</div>

                        <nav class="profile-nav">
                            <button class="profile-nav-btn active" data-tab="info" onclick="switchTab(this, 'info')">
                                <i class="bi bi-person"></i> My Info
                            </button>
                            <button class="profile-nav-btn" data-tab="password" onclick="switchTab(this, 'password')">
                                <i class="bi bi-lock"></i> Change Password
                            </button>
                            <button class="profile-nav-btn" data-tab="activity" onclick="switchTab(this, 'activity')">
                                <i class="bi bi-clock-history"></i> Recent Activity
                            </button>
                        </nav>
                    </div>

                    <!-- Right Content -->
                    <div class="profile-content">

                        <!-- Tab 1: My Info -->
                        <div class="profile-tab-panel active" id="tab-info">
                            <div class="profile-card">
                                <div class="profile-card-title">My Information</div>
                                <form id="infoForm" onsubmit="saveInfo(event)">
                                    <div class="profile-form-group">
                                        <label class="profile-form-label" for="adminName">Admin Name</label>
                                        <input type="text" id="adminName" name="name" class="profile-form-input" placeholder="Your name" required>
                                    </div>
                                    <div class="profile-form-group">
                                        <label class="profile-form-label" for="adminEmail">Email Address</label>
                                        <input type="email" id="adminEmail" name="email" class="profile-form-input" placeholder="your@email.com" required>
                                    </div>
                                    <div id="infoMsg" class="profile-form-msg" style="display:none;"></div>
                                    <button type="submit" class="profile-save-btn">
                                        <i class="bi bi-check-lg"></i> Save Changes
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Tab 2: Change Password -->
                        <div class="profile-tab-panel" id="tab-password">
                            <div class="profile-card">
                                <div class="profile-card-title">Change Password</div>
                                <form id="passwordForm" onsubmit="changePassword(event)">
                                    <div class="profile-form-group">
                                        <label class="profile-form-label" for="currentPassword">Current Password</label>
                                        <div class="profile-input-wrap">
                                            <input type="password" id="currentPassword" name="current_password" class="profile-form-input" placeholder="Enter current password" required>
                                            <button type="button" class="profile-eye-btn" onclick="togglePwd('currentPassword', this)"><i class="bi bi-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="profile-form-group">
                                        <label class="profile-form-label" for="newPassword">New Password</label>
                                        <div class="profile-input-wrap">
                                            <input type="password" id="newPassword" name="new_password" class="profile-form-input" placeholder="Enter new password" required minlength="6">
                                            <button type="button" class="profile-eye-btn" onclick="togglePwd('newPassword', this)"><i class="bi bi-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="profile-form-group">
                                        <label class="profile-form-label" for="confirmPassword">Confirm New Password</label>
                                        <div class="profile-input-wrap">
                                            <input type="password" id="confirmPassword" name="confirm_password" class="profile-form-input" placeholder="Re-enter new password" required>
                                            <button type="button" class="profile-eye-btn" onclick="togglePwd('confirmPassword', this)"><i class="bi bi-eye"></i></button>
                                        </div>
                                    </div>
                                    <div id="pwdMsg" class="profile-form-msg" style="display:none;"></div>
                                    <button type="submit" class="profile-save-btn">
                                        <i class="bi bi-shield-lock"></i> Update Password
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Tab 3: Recent Activity -->
                        <div class="profile-tab-panel" id="tab-activity">
                            <div class="profile-card">
                                <div class="profile-card-title">Recent Activity</div>
                                <div id="activityList" class="activity-list">
                                    <div style="text-align:center; padding:32px; color:#999;">Loading activity...</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const PROFILE_API = '/crochet-bloomsv2/admin/api/profile.php';
        const LOGS_API = '/crochet-bloomsv2/admin/api/logs.php';

        function showToast(msg, type = 'success') {
            const t = document.createElement('div');
            t.className = `admin-toast ${type}`;
            t.textContent = msg;
            document.body.appendChild(t);
            setTimeout(() => t.classList.add('show'), 10);
            setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3000);
        }

        // Tab switching
        function switchTab(btn, tabId) {
            document.querySelectorAll('.profile-nav-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.profile-tab-panel').forEach(p => p.classList.remove('active'));
            document.getElementById('tab-' + tabId).classList.add('active');

            if (tabId === 'activity') {
                loadActivity();
            }
        }

        // Load profile data
        function loadProfile() {
            fetch(`${PROFILE_API}?action=get`)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data) return;
                    const admin = data.data;

                    // Populate form
                    document.getElementById('adminName').value = admin.Admin_Name || '';
                    document.getElementById('adminEmail').value = admin.Admin_Email || '';
                    document.getElementById('profileName').textContent = admin.Admin_Name || 'Admin';

                    // Avatar or initials
                    if (admin.Admin_Avatar) {
                        setAvatar('/crochet-bloomsv2/images/avatars/' + admin.Admin_Avatar);
                    } else {
                        setInitials(admin.Admin_Name || 'A');
                    }
                })
                .catch(err => console.error('Failed to load profile:', err));
        }

        function setAvatar(src) {
            const img = document.getElementById('avatarImg');
            const initials = document.getElementById('avatarInitials');
            img.src = src;
            img.style.display = 'block';
            initials.style.display = 'none';
        }

        function setInitials(name) {
            const img = document.getElementById('avatarImg');
            const initials = document.getElementById('avatarInitials');
            const parts = name.trim().split(' ');
            const ini = parts.length >= 2
                ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
                : name.substring(0, 2).toUpperCase();
            initials.textContent = ini;
            initials.style.display = 'flex';
            img.style.display = 'none';
        }

        // Upload avatar
        function uploadAvatar(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            if (!file.type.startsWith('image/')) {
                showToast('Please select a valid image file.', 'error');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                showToast('Image must be under 5MB.', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('avatar', file);

            fetch(`${PROFILE_API}?action=upload-avatar`, {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data.avatar_url) {
                    setAvatar('/crochet-bloomsv2/images/avatars/' + data.data.avatar_url);
                    showToast('Avatar updated successfully.', 'success');
                } else {
                    showToast(data.message || 'Failed to upload avatar.', 'error');
                }
            })
            .catch(err => {
                showToast('Network error uploading avatar.', 'error');
                console.error(err);
            });

            // Reset input
            input.value = '';
        }

        // Save info
        function saveInfo(event) {
            event.preventDefault();
            const msgEl = document.getElementById('infoMsg');
            const name = document.getElementById('adminName').value.trim();
            const email = document.getElementById('adminEmail').value.trim();

            if (!name || !email) {
                showMsg(msgEl, 'Please fill in all fields.', 'error');
                return;
            }

            fetch(`${PROFILE_API}?action=update-info`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    showMsg(msgEl, 'Profile updated successfully.', 'success');
                    document.getElementById('profileName').textContent = name;
                    setInitials(name);
                    showToast('Profile saved.', 'success');
                } else {
                    showMsg(msgEl, data.message || 'Failed to update profile.', 'error');
                }
            })
            .catch(err => {
                showMsg(msgEl, 'Network error. Please try again.', 'error');
                console.error(err);
            });
        }

        // Change password
        function changePassword(event) {
            event.preventDefault();
            const msgEl = document.getElementById('pwdMsg');
            const current = document.getElementById('currentPassword').value;
            const newPwd = document.getElementById('newPassword').value;
            const confirm = document.getElementById('confirmPassword').value;

            if (!current || !newPwd || !confirm) {
                showMsg(msgEl, 'Please fill in all password fields.', 'error');
                return;
            }
            if (newPwd.length < 6) {
                showMsg(msgEl, 'New password must be at least 6 characters.', 'error');
                return;
            }
            if (newPwd !== confirm) {
                showMsg(msgEl, 'New passwords do not match.', 'error');
                return;
            }

            fetch(`${PROFILE_API}?action=change-password`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ old_password: current, new_password: newPwd })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    showMsg(msgEl, 'Password changed successfully.', 'success');
                    document.getElementById('passwordForm').reset();
                    showToast('Password updated.', 'success');
                } else {
                    showMsg(msgEl, data.message || 'Failed to change password.', 'error');
                }
            })
            .catch(err => {
                showMsg(msgEl, 'Network error. Please try again.', 'error');
                console.error(err);
            });
        }

        // Toggle password visibility
        function togglePwd(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Load activity
        function loadActivity() {
            const container = document.getElementById('activityList');
            container.innerHTML = '<div style="text-align:center; padding:32px; color:#999;">Loading...</div>';

            fetch(`${LOGS_API}?action=list&page=1&per_page=20`)
                .then(r => r.json())
                .then(data => {
                    const logs = data.data.logs;
                    if (data.status !== 'success' || !logs || logs.length === 0) {
                        container.innerHTML = '<div style="text-align:center; padding:32px; color:#999;">No recent activity found.</div>';
                        return;
                    }
                    const colorMap = {
                        'CREATE': { bg: '#e8f5e9', color: '#2e7d32' },
                        'UPDATE': { bg: '#e3f2fd', color: '#1565c0' },
                        'DELETE': { bg: '#ffebee', color: '#c62828' }
                    };
                    container.innerHTML = logs.map(log => {
                        const style = colorMap[log.Action_Type] || { bg: '#f5f5f5', color: '#555' };
                        return `<div class="activity-item">
                            <div class="activity-item-meta">
                                <span class="activity-badge" style="background:${style.bg}; color:${style.color};">${escHtml(log.Action_Type)}</span>
                                <span class="activity-table">${escHtml(log.Table_Name || '')}</span>
                                <span class="activity-time">${formatTimestamp(log.Action_Time)}</span>
                            </div>
                            <div class="activity-details">${escHtml(log.Action_Details || '—')}</div>
                        </div>`;
                    }).join('');
                })
                .catch(err => {
                    container.innerHTML = '<div style="color:#c00; padding:16px; text-align:center;">Error loading activity.</div>';
                    console.error(err);
                });
        }

        // Utility: show inline form message
        function showMsg(el, msg, type) {
            el.textContent = msg;
            el.className = `profile-form-msg ${type}`;
            el.style.display = 'block';
            setTimeout(() => { el.style.display = 'none'; }, 5000);
        }

        function formatTimestamp(dateStr) {
            if (!dateStr) return '—';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' })
                + ' ' + d.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit' });
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        // Init
        loadProfile();
    </script>

    <style>
        /* Profile layout */
        .profile-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 768px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Sidebar */
        .profile-sidebar {
            background: #fff;
            border-radius: 12px;
            padding: 28px 20px 24px;
            box-shadow: 0 2px 12px rgba(92,51,23,0.07);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            position: sticky;
            top: 20px;
        }
        .profile-avatar-wrap {
            margin-bottom: 4px;
        }
        .profile-avatar-container {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            position: relative;
            cursor: pointer;
            overflow: hidden;
            border: 3px solid var(--cream-dark, #F5EBD8);
            transition: border-color 0.2s;
        }
        .profile-avatar-container:hover {
            border-color: var(--brown-light, #C4895A);
        }
        .profile-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .profile-avatar-initials {
            width: 100%;
            height: 100%;
            background: var(--brown-warm, #9B5E2A);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            border-radius: 50%;
        }
        .profile-avatar-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s;
            border-radius: 50%;
        }
        .profile-avatar-overlay i {
            color: #fff;
            font-size: 22px;
        }
        .profile-avatar-container:hover .profile-avatar-overlay {
            opacity: 1;
        }
        .profile-sidebar-name {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--brown-dark, #5C3317);
            text-align: center;
        }
        .profile-sidebar-role {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: -4px;
        }

        /* Nav */
        .profile-nav {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-top: 12px;
        }
        .profile-nav-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 14px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #555;
            cursor: pointer;
            text-align: left;
            transition: background 0.15s, color 0.15s;
        }
        .profile-nav-btn:hover {
            background: var(--cream, #FDF6EE);
            color: var(--brown-dark, #5C3317);
        }
        .profile-nav-btn.active {
            background: var(--cream-dark, #F5EBD8);
            color: var(--brown-dark, #5C3317);
            font-weight: 600;
        }
        .profile-nav-btn i {
            font-size: 16px;
            width: 18px;
        }

        /* Content */
        .profile-content {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        .profile-tab-panel {
            display: none;
        }
        .profile-tab-panel.active {
            display: block;
        }
        .profile-card {
            background: #fff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 12px rgba(92,51,23,0.07);
        }
        .profile-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--brown-dark, #5C3317);
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--cream-dark, #F5EBD8);
        }

        /* Form */
        .profile-form-group {
            margin-bottom: 20px;
        }
        .profile-form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #666;
            margin-bottom: 6px;
        }
        .profile-form-input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e0d5c9;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #333;
            background: #fdfaf7;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        .profile-form-input:focus {
            outline: none;
            border-color: var(--brown-light, #C4895A);
            background: #fff;
        }
        .profile-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .profile-input-wrap .profile-form-input {
            padding-right: 44px;
        }
        .profile-eye-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            font-size: 15px;
            padding: 0;
            display: flex;
            align-items: center;
        }
        .profile-eye-btn:hover {
            color: var(--brown-warm, #9B5E2A);
        }
        .profile-save-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: linear-gradient(135deg, var(--brown-dark, #5C3317), var(--brown-warm, #9B5E2A));
            color: #fff;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
            margin-top: 6px;
        }
        .profile-save-btn:hover {
            opacity: 0.88;
        }
        .profile-form-msg {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .profile-form-msg.success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        .profile-form-msg.error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }

        /* Activity list */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        .activity-item {
            padding: 14px 0;
            border-bottom: 1px solid #f0e8de;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-item-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
            flex-wrap: wrap;
        }
        .activity-badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }
        .activity-table {
            font-size: 12px;
            color: #888;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .activity-time {
            font-size: 12px;
            color: #bbb;
            margin-left: auto;
        }
        .activity-details {
            font-size: 13px;
            color: #555;
            line-height: 1.5;
        }
    </style>
</body>
</html>
