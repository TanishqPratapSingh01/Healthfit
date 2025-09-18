<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_name = htmlspecialchars($_SESSION['first_name']);
$user_id = (int)$_SESSION['user_id'];
require __DIR__ . '/../server/config.php';

// Pull user row for My Data card (email + since)
$stmt = $pdo->prepare("SELECT email, created_at FROM users WHERE id=? LIMIT 1");
$stmt->execute([$user_id]);
$me = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>HealthFit — Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/styles.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html"><span class="text-primary">Health</span>Fit</a>
      <div class="ms-auto d-flex align-items-center gap-3">
        <span class="small text-muted">Hi, <?php echo $user_name; ?> 👋</span>
        <a href="../server/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <!-- KPI Cards -->
    <div class="row g-3">
      <div class="col-md-3">
        <div class="card kpi-card float-in">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-muted">Streak</h6>
              <i class="bi bi-fire text-warning fs-4"></i>
            </div>
            <h3 id="streak">3 days</h3>
            <small class="text-success">+1 today</small>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card kpi-card float-in delay-1">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-muted">BMI</h6>
              <i class="bi bi-activity text-primary fs-4"></i>
            </div>
            <h3 id="bmiValue">—</h3>
            <small id="bmiLabel" class="text-muted">Calculate below</small>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card kpi-card float-in delay-2">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-muted">Workouts Logged</h6>
              <i class="bi bi-bar-chart text-success fs-4"></i>
            </div>
            <h3 id="workoutCount">0</h3>
            <small class="text-muted">This week</small>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card kpi-card float-in delay-3">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h6 class="text-muted">Water</h6>
              <i class="bi bi-droplet fs-4 text-info"></i>
            </div>
            <h3 id="waterNow">0 / 8</h3>
            <small class="text-muted">glasses today</small>
          </div>
        </div>
      </div>
    </div>

    <!-- My Data + BMI + Workout Logger -->
    <div class="row g-4 mt-1">
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header"><strong>My Data</strong></div>
          <div class="card-body small">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar placeholder me-3"></div>
              <div>
                <div class="fw-semibold"><?php echo $user_name; ?></div>
                <div class="text-muted"><?php echo htmlspecialchars($me['email']); ?></div>
                <div class="text-muted">Member since: <?php echo htmlspecialchars(date('M Y', strtotime($me['created_at']))); ?></div>
              </div>
            </div>
            <div class="border-top pt-2">
              <div class="d-flex justify-content-between"><span>Daily Steps</span><span id="stepsNow">0</span></div>
              <input id="stepsInput" type="number" class="form-control form-control-sm mt-2" placeholder="Add steps (demo)" min="0">
              <button id="addSteps" class="btn btn-outline-primary btn-sm mt-2">Add</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center">
            <i class="bi bi-heart-pulse me-2"></i><strong>BMI Calculator</strong>
          </div>
          <div class="card-body">
            <form id="bmiForm" class="row g-2">
              <div class="col-6">
                <label class="form-label">Height (cm)</label>
                <input type="number" min="50" max="250" id="height" class="form-control" required />
              </div>
              <div class="col-6">
                <label class="form-label">Weight (kg)</label>
                <input type="number" min="20" max="300" id="weight" class="form-control" required />
              </div>
              <div class="col-12">
                <button class="btn btn-primary">Calculate</button>
              </div>
            </form>
            <div class="alert alert-info mt-3 d-none" id="bmiResult"></div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center">
            <i class="bi bi-journal-plus me-2"></i><strong>Log a Workout</strong>
          </div>
          <div class="card-body">
            <form id="workoutForm" class="row g-2">
              <div class="col-md-4">
                <label class="form-label">Type</label>
                <select class="form-select" name="type" required>
                  <option value="">Choose…</option>
                  <option>Run</option><option>Walk</option><option>Cycle</option><option>Strength</option><option>Yoga</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Duration (min)</label>
                <input class="form-control" type="number" name="duration" min="5" required />
              </div>
              <div class="col-md-4">
                <label class="form-label">Calories</label>
                <input class="form-control" type="number" name="calories" min="0" required />
              </div>
              <div class="col-12">
                <button class="btn btn-success">Save</button>
              </div>
            </form>
            <div id="workoutMsg" class="small mt-2 text-muted"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tasks + Water Tracker + Chart -->
    <div class="row g-4 mt-1">
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header"><strong>Daily Health Tasks</strong></div>
          <div class="card-body">
            <ul id="tasks" class="list-unstyled task-list">
              <li><input type="checkbox" data-k="hydration"> Drink 8 glasses of water</li>
              <li><input type="checkbox" data-k="walk"> 20-min walk</li>
              <li><input type="checkbox" data-k="stretch"> 10-min mobility/stretch</li>
              <li><input type="checkbox" data-k="protein"> Hit protein target</li>
              <li><input type="checkbox" data-k="sleep"> 7+ hours sleep</li>
            </ul>
            <button id="resetTasks" class="btn btn-outline-secondary btn-sm mt-2">Reset for Today</button>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center">
            <strong class="me-2">Workouts — Last 14 entries</strong>
            <span class="text-muted small">(live from DB)</span>
          </div>
          <div class="card-body">
            <canvas id="wkChart" height="110"></canvas>
            <div class="table-responsive mt-3">
              <table class="table table-sm align-middle">
                <thead><tr><th>Date</th><th>Type</th><th>Duration</th><th>Calories</th></tr></thead>
                <tbody id="wkRows"><tr><td colspan="4" class="text-muted">Loading…</td></tr></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>

  <!-- Chatbot -->
  <button id="chat-toggle" class="chat-toggle btn btn-primary"><i class="bi bi-chat-dots"></i></button>
  <div id="chatbox" class="chatbox shadow-lg">
    <div class="chatbox__header">
      <strong><i class="bi bi-robot me-2"></i>CoachBot</strong>
      <button class="btn btn-sm btn-outline-light" id="chat-close"><i class="bi bi-x"></i></button>
    </div>
    <div class="chatbox__body" id="chat-body"></div>
    <form id="chat-form" class="chatbox__input">
      <input type="text" class="form-control" id="chat-input" placeholder="Ask a quick fitness question…" required />
      <button class="btn btn-primary" type="submit"><i class="bi bi-send"></i></button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/app.js"></script>
</body>
</html>
