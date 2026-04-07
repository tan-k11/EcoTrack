<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';
$member_id = $_SESSION['member_id'];

// Fetch user profile
$stmt = $conn->prepare("SELECT fullname, email, phone, dob, age, country, state, issues, reg_date FROM members WHERE id = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch subscribed events (past, ongoing, upcoming)
$today = date('Y-m-d');
$ev_stmt = $conn->prepare(
    "SELECT e.id, e.event_name, e.event_date, e.location, e.description, e.proposed_by
     FROM events e
     INNER JOIN event_subscriptions es ON es.event_id = e.id
     WHERE es.member_id = ?
     ORDER BY e.event_date ASC"
);
$ev_stmt->bind_param("i", $member_id);
$ev_stmt->execute();
$ev_result = $ev_stmt->get_result();
$events_past = $events_ongoing = $events_upcoming = [];
while ($ev = $ev_result->fetch_assoc()) {
    if ($ev['event_date'] < $today)       $events_past[]     = $ev;
    elseif ($ev['event_date'] === $today) $events_ongoing[]  = $ev;
    else                                  $events_upcoming[] = $ev;
}
$ev_stmt->close();
?>
<?php include 'header.php'; ?>
<style>
    .dashboard-wrap { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #2b6a4a, #4caf73);
        color: white; border-radius: 12px;
        padding: 2rem 2.5rem; margin-bottom: 2rem;
        display: flex; align-items: center; gap: 1.5rem;
    }
    .avatar {
        width: 70px; height: 70px;
        background: rgba(255,255,255,0.25);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; font-weight: bold; flex-shrink: 0;
    }
    .welcome-text h2 { margin: 0 0 4px; font-size: 1.6rem; }
    .welcome-text p  { margin: 0; opacity: 0.88; }

    /* Tabs */
    .tab-bar {
        display: flex; gap: 0; border-bottom: 2px solid #e0e0e0;
        margin-bottom: 1.8rem;
    }
    .tab-btn {
        padding: 10px 24px; border: none; background: none;
        cursor: pointer; font-size: 0.95rem; font-weight: 600;
        color: #888; border-bottom: 3px solid transparent;
        margin-bottom: -2px; transition: all 0.2s;
    }
    .tab-btn.active { color: #2b6a4a; border-bottom-color: #2b6a4a; }
    .tab-btn:hover  { color: #2b6a4a; }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    /* Info Cards */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.2rem; margin-bottom: 2rem;
    }
    .info-card {
        background: white; border-radius: 10px;
        padding: 1.3rem 1.5rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        border-left: 4px solid #2b6a4a;
    }
    .info-card .label {
        font-size: 0.76rem; text-transform: uppercase;
        color: #999; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px;
    }
    .info-card .value { font-size: 1rem; color: #222; font-weight: 600; }

    /* Issues tags */
    .section-card {
        background: white; border-radius: 10px;
        padding: 1.4rem 1.6rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
    }
    .section-card h4 { color: #2b6a4a; margin: 0 0 10px; }
    .issue-tag {
        display: inline-block; background: #eafaf1;
        color: #1e8449; border: 1px solid #a9dfbf;
        border-radius: 20px; padding: 4px 14px;
        font-size: 0.84rem; margin: 3px;
    }

    /* Event list in dashboard */
    .ev-group-title {
        font-size: 0.78rem; text-transform: uppercase; font-weight: 700;
        letter-spacing: 0.5px; color: #fff;
        display: inline-block; padding: 3px 12px; border-radius: 20px;
        margin-bottom: 10px;
    }
    .ev-group-title.past     { background: #8e8e8e; }
    .ev-group-title.ongoing  { background: #e67e22; }
    .ev-group-title.upcoming { background: #2b6a4a; }

    .ev-item {
        background: white; border-radius: 8px;
        padding: 1rem 1.3rem; margin-bottom: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        display: flex; justify-content: space-between;
        align-items: flex-start; gap: 1rem; flex-wrap: wrap;
    }
    .ev-item-info h5 { margin: 0 0 3px; font-size: 0.97rem; color: #1e3d2a; }
    .ev-item-info span { font-size: 0.82rem; color: #777; }
    .proposed-tag {
        background: #fff3cd; color: #856404;
        border: 1px solid #ffc107;
        border-radius: 20px; padding: 2px 10px;
        font-size: 0.75rem; font-weight: 700;
        white-space: nowrap;
    }
    .no-events { color: #aaa; font-size: 0.9rem; padding: 0.5rem 0; }

    /* Action row */
    .action-row { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1.5rem; }
    .btn-dash {
        padding: 10px 22px; border-radius: 6px; text-decoration: none;
        font-weight: bold; font-size: 0.95rem; border: none;
        cursor: pointer; transition: opacity 0.2s;
    }
    .btn-dash:hover { opacity: 0.85; }
    .btn-home   { background: #2b6a4a; color: white; }
    .btn-logout { background: #e74c3c; color: white; }

    @media(max-width:600px) {
        .welcome-banner { flex-direction: column; text-align: center; }
    }
</style>


<div class="dashboard-wrap">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="avatar"><?php echo strtoupper(substr($user['fullname'], 0, 1)); ?></div>
        <div class="welcome-text">
            <h2>Welcome, <?php echo htmlspecialchars(explode(' ', $user['fullname'])[0]); ?>!</h2>
            <p>Member since <?php echo date('F Y', strtotime($user['reg_date'])); ?></p>
        </div>
    </div>

    <!-- Tab Bar -->
    <div class="tab-bar">
        <button class="tab-btn active" onclick="showTab('profile', this)">My Profile</button>
        <button class="tab-btn"       onclick="showTab('initiatives', this)">Initiatives</button>
    </div>

    <!-- ── TAB: My Profile ───────────────────────────────── -->
    <div class="tab-panel active" id="tab-profile">
        <div class="info-grid">
            <div class="info-card">
                <div class="label">Full Name</div>
                <div class="value"><?php echo htmlspecialchars($user['fullname']); ?></div>
            </div>
            <div class="info-card">
                <div class="label">Email Address</div>
                <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            <div class="info-card">
                <div class="label">Phone Number</div>
                <div class="value"><?php echo htmlspecialchars($user['phone']); ?></div>
            </div>
            <div class="info-card">
                <div class="label">Date of Birth</div>
                <div class="value"><?php echo date('d M Y', strtotime($user['dob'])); ?></div>
            </div>
            <div class="info-card">
                <div class="label">Age</div>
                <div class="value"><?php echo $user['age']; ?> years</div>
            </div>
            <div class="info-card">
                <div class="label">Country</div>
                <div class="value">
                    <?php echo htmlspecialchars($user['country']);
                    echo $user['state'] ? ', ' . htmlspecialchars($user['state']) : ''; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($user['issues'])): ?>
        <div class="section-card">
            <h4>Issues You Care About</h4>
            <?php foreach (explode(',', $user['issues']) as $iss): ?>
                <span class="issue-tag"><?php echo htmlspecialchars(trim($iss)); ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="action-row">
            <a href="index.php"   class="btn-dash btn-home">Go to Homepage</a>
            <a href="logout.php"  class="btn-dash btn-logout">Logout</a>
        </div>
    </div>

    <!-- ── TAB: Initiatives ──────────────────────────────── -->
    <div class="tab-panel" id="tab-initiatives">

        <?php
        $total = count($events_past) + count($events_ongoing) + count($events_upcoming);
        if ($total === 0): ?>
            <div style="text-align:center; padding:3rem; color:#aaa;">
                <p>You haven't joined any events yet.</p>
                <a href="initiatives.php" class="btn-dash btn-home" style="display:inline-block; margin-top:0.5rem;">Browse Events</a>
            </div>
        <?php else: ?>

            <?php if (!empty($events_ongoing)): ?>
                <div class="section-card">
                    <span class="ev-group-title ongoing">Happening Today</span>
                    <?php foreach ($events_ongoing as $ev): ?>
                        <div class="ev-item">
                            <div class="ev-item-info">
                                <h5><?php echo htmlspecialchars($ev['event_name']); ?></h5>
                                <span><?php echo date('d M Y', strtotime($ev['event_date'])); ?> &middot; <?php echo htmlspecialchars($ev['location']); ?></span>
                            </div>
                            <?php if ($ev['proposed_by'] == $member_id): ?>
                                <span class="proposed-tag">You proposed</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($events_upcoming)): ?>
                <div class="section-card">
                    <span class="ev-group-title upcoming">Upcoming</span>
                    <?php foreach ($events_upcoming as $ev): ?>
                        <div class="ev-item">
                            <div class="ev-item-info">
                                <h5><?php echo htmlspecialchars($ev['event_name']); ?></h5>
                                <span><?php echo date('d M Y', strtotime($ev['event_date'])); ?> &middot; <?php echo htmlspecialchars($ev['location']); ?></span>
                            </div>
                            <?php if ($ev['proposed_by'] == $member_id): ?>
                                <span class="proposed-tag">You proposed</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($events_past)): ?>
                <div class="section-card">
                    <span class="ev-group-title past">Past Events</span>
                    <?php foreach ($events_past as $ev): ?>
                        <div class="ev-item" style="opacity:0.7;">
                            <div class="ev-item-info">
                                <h5><?php echo htmlspecialchars($ev['event_name']); ?></h5>
                                <span><?php echo date('d M Y', strtotime($ev['event_date'])); ?> &middot; <?php echo htmlspecialchars($ev['location']); ?></span>
                            </div>
                            <?php if ($ev['proposed_by'] == $member_id): ?>
                                <span class="proposed-tag">You proposed</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <a href="initiatives.php" class="btn-dash btn-home" style="display:inline-block;">Browse More Events</a>
        <?php endif; ?>
    </div>

</div>

<script>
function showTab(name, el) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    el.classList.add('active');
}
</script>

<?php include 'footer.php'; ?>
