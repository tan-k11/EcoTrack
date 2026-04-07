<?php
include 'db.php';
include 'header.php';

$member_id = $_SESSION['member_id'] ?? null;
$success = '';
$error   = '';

// ── Join an event ─────────────────────────────────────────────
if ($member_id && isset($_POST['join_event_id'])) {
    $eid = (int)$_POST['join_event_id'];
    $chk = $conn->prepare("SELECT id FROM event_subscriptions WHERE event_id=? AND member_id=?");
    $chk->bind_param("ii", $eid, $member_id);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows === 0) {
        $ins = $conn->prepare("INSERT INTO event_subscriptions (event_id, member_id) VALUES (?, ?)");
        $ins->bind_param("ii", $eid, $member_id);
        $ins->execute();
        $ins->close();
        $success = "You have joined this event!";
    } else {
        $error = "You have already joined this event.";
    }
    $chk->close();
}

// ── Delete/Modify Logic ──────────────────────────────────────
if ($member_id && isset($_POST['delete_event_id'])) {
    $eid = (int)$_POST['delete_event_id'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id=? AND proposed_by=? AND status != 'approved'");
    $stmt->bind_param("ii", $eid, $member_id);
    if ($stmt->execute()) $success = "Initiative deleted successfully.";
    $stmt->close();
}

// ── Propose/Update Event ───────────────────
if ($member_id && isset($_POST['propose_event'])) {
    $event_id    = isset($_POST['event_id']) ? (int)$_POST['event_id'] : null;
    $event_name  = htmlspecialchars(trim($_POST['event_name']));
    $event_date  = $_POST['event_date'];
    $location    = htmlspecialchars(trim($_POST['location']));
    $description = htmlspecialchars(trim($_POST['description']));
    $is_in_person = isset($_POST['is_in_person']) ? 1 : 0;
    $min_people   = (int)$_POST['min_people'];
    $keywords     = htmlspecialchars(trim($_POST['keywords']));

    if ($event_name && $event_date && $location && $description) {
        if ($event_id) {
            // Update existing (reset status to pending)
            $stmt = $conn->prepare("UPDATE events SET event_name=?, event_date=?, location=?, description=?, is_in_person=?, min_people=?, status='pending', keywords=? WHERE id=? AND proposed_by=?");
            $stmt->bind_param("ssssiissi", $event_name, $event_date, $location, $description, $is_in_person, $min_people, $keywords, $event_id, $member_id);
            $success = "Initiative updated and sent for re-verification!";
        } else {
            // New proposal
            $stmt = $conn->prepare("INSERT INTO events (event_name, event_date, location, description, proposed_by, is_in_person, min_people, keywords, status) VALUES (?,?,?,?,?,?,?,?, 'pending')");
            $stmt->bind_param("ssssiiis", $event_name, $event_date, $location, $description, $member_id, $is_in_person, $min_people, $keywords);
            $success = "Your event has been proposed successfully!";
        }
        
        if ($stmt->execute()) {
            if (!$event_id) {
                $new_id = $stmt->insert_id;
                $sub = $conn->prepare("INSERT IGNORE INTO event_subscriptions (event_id, member_id) VALUES (?,?)");
                $sub->bind_param("ii", $new_id, $member_id);
                $sub->execute();
                $sub->close();
            }
        } else {
            $error = "Failed to process request. Please try again.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}

// Fetch joined event IDs
$joined_ids = [];
if ($member_id) {
    $j = $conn->query("SELECT event_id FROM event_subscriptions WHERE member_id = $member_id");
    while ($row = $j->fetch_assoc()) $joined_ids[] = $row['event_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* AJAX Search bar */
        .search-container {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .search-container input {
            flex: 1;
            padding: 12px 20px;
            border: 1.5px solid #eee;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-container input:focus { border-color: var(--primary); }

        /* My Initiatives Section */
        .my-initiatives {
            background: #f8fbf9;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            border: 1px solid #e1ede6;
        }
        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-pending { background: #fff4e5; color: #b7791f; }
        .status-approved { background: #e6fffa; color: #2c7a7b; }
        .status-rejected { background: #fff5f5; color: #c53030; }

        .action-btns {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            border: none;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-edit { background: #ebf4ff; color: #3182ce; }
        .btn-delete { background: #fff5f5; color: #e53e3e; }
        .btn-small:hover { opacity: 0.8; transform: translateY(-1px); }

        /* General UI Enhancements */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .btn-propose {
            background: var(--primary);
            color: black;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(43, 106, 74, 0.2);
        }
        .btn-propose:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(43, 106, 74, 0.3); }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }
        .event-card {
            background: white;
            border-radius: 15px;
            padding: 1.8rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-top: 4px solid var(--primary);
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            transition: transform 0.3s;
        }
        .event-card:hover { transform: translateY(-5px); }
        .event-card h4 { margin: 0; color: var(--primary-dark); font-size: 1.2rem; }
        .event-meta { font-size: 0.9rem; color: #666; display: flex; gap: 12px; flex-wrap: wrap; }
        .event-desc { font-size: 0.95rem; color: #555; flex: 1; line-height: 1.5; }
        
        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #f0f0f0;
        }

        /* Modal & Form */
        .modal-overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5);
            z-index: 1500; align-items: center; justify-content: center;
            backdrop-filter: blur(4px);
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: white; border-radius: 20px; padding: 2.5rem;
            width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;
            position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }
        .modal-close { position: absolute; top: 20px; right: 20px; border: none; background: none; font-size: 1.5rem; cursor: pointer; color: #aaa; }
        
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 0.9rem; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; padding: 12px; border: 1.5px solid #eee; border-radius: 8px; font-family: inherit; font-size: 1rem; transition: border-color 0.2s;
        }
        .form-group input:focus { border-color: var(--primary); outline: none; }

        /* Custom Popup */
        .custom-popup-overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6);
            z-index: 2000; align-items: center; justify-content: center;
        }
        .custom-popup {
            background: white; padding: 2.5rem; border-radius: 20px; max-width: 420px;
            text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        .popup-icon { font-size: 3.5rem; color: #fbbc04; margin-bottom: 1rem; }
    </style>
</head>
<body>

<div class="container">

    <?php if ($success): ?><div class="msg success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="msg error"><?php echo $error; ?></div><?php endif; ?>

    <!-- ── Search Initiatives (AJAX-ready) ──────────────── -->
    <div class="search-container">
        <i class="fa-solid fa-magnifying-glass" style="color:#888;"></i>
        <input type="text" id="initiativeSearch" placeholder="Search by name, location or keyword (e.g. Tree, Cleanup)..." onkeyup="searchInitiatives()">
    </div>

    <!-- ── My Proposed Initiatives ───────────────────────── -->
    <?php if ($member_id): 
        $my_res = $conn->query("SELECT * FROM events WHERE proposed_by = $member_id ORDER BY reg_date DESC");
        if ($my_res && $my_res->num_rows > 0):
    ?>
    <section class="my-initiatives">
        <h3 style="margin-top:0;"><i class="fa-solid fa-user-gear"></i> My Proposed Initiatives</h3>
        <p style="font-size:0.9rem; color:#666; margin-bottom:1.5rem;">Manage your submissions and track their verification status.</p>
        <div class="events-grid">
            <?php while ($my = $my_res->fetch_assoc()): ?>
            <div class="event-card" style="border-top-color: #3182ce; padding: 1.2rem;">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <h4 style="font-size:1.1rem;"><?php echo htmlspecialchars($my['event_name']); ?></h4>
                    <span class="status-badge status-<?php echo $my['status']; ?>"><?php echo $my['status']; ?></span>
                </div>
                <p class="event-desc" style="font-size:0.85rem;"><?php echo substr(htmlspecialchars($my['description']),0,100).'...'; ?></p>
                <div class="action-btns">
                    <?php if ($my['status'] != 'approved'): ?>
                        <button class="btn-small btn-edit" onclick="editInitiative(<?php echo htmlspecialchars(json_encode($my)); ?>)">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <form method="POST" style="margin:0;" onsubmit="return confirm('Archive/Delete this proposal?')">
                            <input type="hidden" name="delete_event_id" value="<?php echo $my['id']; ?>">
                            <button type="submit" class="btn-small btn-delete">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                    <?php else: ?>
                        <span style="font-size:0.85rem; color:#2c7a7b; font-weight:600;"><i class="fa-solid fa-circle-check"></i> Verified</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; endif; ?>

    <!-- ── Community Header ─────────────────────────────── -->
    <div class="page-header">
        <div>
            <h2>Community Initiatives</h2>
            <p style="margin:0; color:#666; font-size:1rem;">Discover and join environmental actions curated by the community.</p>
        </div>
        <?php if ($member_id): ?>
            <button class="btn-propose" onclick="openProposalModal()">
                <i class="fa-solid fa-plus"></i> Propose Initiative
            </button>
        <?php else: ?>
            <a href="login.php" class="btn-propose" style="text-decoration:none;">Login to Propose</a>
        <?php endif; ?>
    </div>

    <!-- ── Live Grid ────────────────────────────────────── -->
    <div id="initiativesGrid" class="events-grid">
        <?php
        $res = $conn->query("SELECT e.*, (SELECT COUNT(*) FROM event_subscriptions WHERE event_id = e.id) AS sub_count FROM events e WHERE e.status = 'approved' ORDER BY e.event_date ASC");
        if ($res && $res->num_rows > 0):
            while ($ev = $res->fetch_assoc()):
                $is_joined = in_array($ev['id'], $joined_ids);
        ?>
        <div class="event-card initiative-item">
            <h4><?php echo htmlspecialchars($ev['event_name']); ?></h4>
            <div class="event-meta">
                <span><i class="fa-solid fa-calendar-day"></i> <?php echo date('d M Y', strtotime($ev['event_date'])); ?></span>
                <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($ev['location']); ?></span>
            </div>
            <p class="event-desc"><?php echo htmlspecialchars($ev['description']); ?></p>
            <div class="event-footer">
                <span style="font-size:0.9rem; color:#888; font-weight:500;"><i class="fa-solid fa-users"></i> <?php echo $ev['sub_count']; ?> joined</span>
                <?php if ($member_id): ?>
                    <?php if ($is_joined): ?>
                        <button class="btn-nav-outline" style="color:var(--primary); border-color:var(--primary); cursor:default;" disabled>Joined</button>
                    <?php else: ?>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="join_event_id" value="<?php echo $ev['id']; ?>">
                            <button type="submit" class="btn btn-primary" style="padding: 8px 20px; font-size:0.9rem; color: black;">Join</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn-nav-outline" style="color:var(--primary); border-color:var(--primary);">Login</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p>No verified initiatives found matching your search.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ── Modals ────────────────────────────────────────── -->
<?php if ($member_id): ?>
<div class="modal-overlay" id="proposeModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeProposalModal()">&times;</button>
        <h3 id="modalTitle" style="margin-top:0; color:var(--primary-dark);">Propose an Initiative</h3>
        <p style="font-size:0.9rem; color:#666; margin-bottom:1.5rem;">Fill out the details below. Our team typically verifies proposals within 24 hours.</p>
        
        <form id="proposalForm" method="POST" action="initiatives.php">
            <input type="hidden" name="propose_event" value="1">
            <input type="hidden" id="edit_id" name="event_id" value="">
            
            <div class="form-group">
                <label for="event_name">Initiative Name <span style="color:red">*</span></label>
                <input type="text" id="event_name" name="event_name" required placeholder="e.g. Urban Reforestation Movement">
            </div>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label for="event_date">Planned Date <span style="color:red">*</span></label>
                    <input type="date" id="event_date" name="event_date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="location">Location <span style="color:red">*</span></label>
                    <input type="text" id="location" name="location" required placeholder="City, Country">
                </div>
            </div>

            <div class="form-group" style="background:#f9f9f9; padding:15px; border-radius:10px; border:1px solid #eee;">
                <label style="cursor:pointer; display:flex; align-items:center; gap:10px; margin-bottom:0;">
                    <input type="checkbox" id="is_in_person" name="is_in_person" style="width:auto;" onchange="toggleMinPeople(this.checked)">
                    <span>Is this an in-person initiative?</span>
                </label>
                <div id="minPeopleGroup" style="display:none; margin-top:15px;">
                    <label for="min_people">Minimum participants required</label>
                    <input type="number" id="min_people" name="min_people" min="0" value="0">
                </div>
            </div>

            <div class="form-group">
                <label for="keywords">Search Tags / Keywords</label>
                <input type="text" id="keywords" name="keywords" placeholder="e.g. tree, cleanup, solar, mumbai">
            </div>

            <div class="form-group">
                <label for="description">Detailed Description <span style="color:red">*</span></label>
                <textarea id="description" name="description" rows="4" required placeholder="What are the goals of this initiative? How can people participate?"></textarea>
            </div>
            
            <button type="submit" id="submitBtn" class="btn btn-primary" style="width:100%; padding:15px;">Submit Proposal</button>
        </form>
    </div>
</div>

<div class="custom-popup-overlay" id="warningPopup">
    <div class="custom-popup">
        <div class="popup-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
        <h3 style="margin-top:0;">Re-verification Required</h3>
        <p>Modifying this initiative will reset its status to <strong>Pending</strong>. It will be temporarily hidden from the public until verified again.</p>
        <div style="display:flex; gap:15px; margin-top:2rem;">
            <button class="btn" style="flex:1; background:#eee;" onclick="closeWarning()">Cancel</button>
            <button class="btn btn-primary" style="flex:1;" onclick="proceedWithEdit()">I Understand, Proceed</button>
        </div>
    </div>
</div>

<script>
let pendingEditData = null;

function openProposalModal() {
    document.getElementById('edit_id').value = '';
    document.getElementById('proposalForm').reset();
    document.getElementById('modalTitle').innerText = 'Propose an Initiative';
    document.getElementById('submitBtn').innerText = 'Submit Proposal';
    document.getElementById('minPeopleGroup').style.display = 'none';
    document.getElementById('proposeModal').classList.add('open');
}

function closeProposalModal() { document.getElementById('proposeModal').classList.remove('open'); }

function toggleMinPeople(show) { document.getElementById('minPeopleGroup').style.display = show ? 'block' : 'none'; }

function editInitiative(data) {
    pendingEditData = data;
    document.getElementById('warningPopup').style.display = 'flex';
}

function closeWarning() {
    document.getElementById('warningPopup').style.display = 'none';
    pendingEditData = null;
}

function proceedWithEdit() {
    const data = pendingEditData;
    closeWarning();
    
    document.getElementById('edit_id').value = data.id;
    document.getElementById('event_name').value = data.event_name;
    document.getElementById('event_date').value = data.event_date;
    document.getElementById('location').value = data.location;
    document.getElementById('description').value = data.description;
    document.getElementById('keywords').value = data.keywords || '';
    document.getElementById('is_in_person').checked = data.is_in_person == 1;
    toggleMinPeople(data.is_in_person == 1);
    document.getElementById('min_people').value = data.min_people;
    
    document.getElementById('modalTitle').innerText = 'Edit Initiative';
    document.getElementById('submitBtn').innerText = 'Update & Re-verify';
    document.getElementById('proposeModal').classList.add('open');
}

function searchInitiatives() {
    const query = document.getElementById('initiativeSearch').value.toLowerCase();
    const items = document.querySelectorAll('.initiative-item');
    items.forEach(item => {
        const text = item.innerText.toLowerCase();
        item.style.display = text.includes(query) ? 'flex' : 'none';
    });
}
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
