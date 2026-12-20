<?php
  require 'session_config.php';
  require __DIR__ . '/connect.php';

  $search = trim($_GET['q'] ?? '');
  $filter = trim($_GET['filter'] ?? '');
  $page = max(1, (int) ($_GET['page'] ?? 1));
  $perPage = 10;

  $where = [];
  $params = [];
  if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
  }
  if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
  }
  $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
  $fromSql = ' FROM Course m INNER JOIN Subject s ON m.SubjectID = s.SubjectID';

  $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
  $count->execute($params);
  $totalRecords = (int) $count->fetchColumn();
  $totalPages = max(1, (int) ceil($totalRecords / $perPage));
  $page = min($page, $totalPages);
  $offset = ($page - 1) * $perPage;

  $sql = 'SELECT m.CourseID, m.Title, m.Description, m.ImageURL, m.MainImage,
                 m.Level, m.DurationWeeks, s.SubjectName'
       . $fromSql . $whereSql
       . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

  $stmt = $pdo->prepare($sql);
  foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $courses = $stmt->fetchAll();

  $totalCourses = $totalRecords;
  $subjects = array_unique(array_column($courses, 'SubjectName'));
  $categorySummary = $subjects ? implode(' • ', $subjects) : 'None';
  $topHighlights = array_slice($courses, 0, 2);

  $beginnerCourses = array_filter($courses, function ($c) {
    return $c['Level'] === 'Beginner';
  });

  $totalWeeks = 0;
  foreach ($courses as $c) {
    $totalWeeks += (int) $c['DurationWeeks'];
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- View Switcher -->
  <input type="radio" name="page-view" id="tab-home" class="view-toggle" checked />
  <input type="radio" name="page-view" id="tab-courses" class="view-toggle" />

  <header>
    <h1>EduHub Learning Platform</h1>
    <nav aria-label="Main Navigation">
      <ul>
        <li><label for="tab-home" class="nav-tab-btn">Home</label></li>
        <li><label for="tab-courses" class="nav-tab-btn">Courses</label></li>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="#announcements" onclick="document.getElementById('tab-home').checked = true;">Announcements</a></li>
        <li><a href="#multimedia" onclick="document.getElementById('tab-home').checked = true;">Multimedia</a></li>
        <li><a href="#resources" onclick="document.getElementById('tab-home').checked = true;">Study Materials</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <!-- Home View -->
  <div class="layout-container home-view">
    <main>
      <!-- Welcome Banner -->
      <section class="course-banner">
        <h2>Welcome to EduHub &mdash; Pick a topic and dive right in !!</h2>
        <p>Dive into a new programming language, review lecture demonstrations, or grab your exam prep guides below.</p>
      </section>

      <!-- Course at a Glance -->
      <section id="course-glance">
        <h2>Course at a Glance</h2>
        <p>Quick overview of all available courses and their durations:</p>
        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php else: ?>
          <ul>
            <?php foreach ($courses as $course): ?>
              <li>
                <?= htmlspecialchars($course['Title']) ?> &mdash;
                <?= (int) $course['DurationWeeks'] ?> weeks
                (<?= htmlspecialchars($course['Level']) ?>)
              </li>
            <?php endforeach; ?>
          </ul>
          <p><strong>Total study time: <?= $totalWeeks ?> weeks</strong></p>
        <?php endif; ?>
      </section>

      <!-- Beginner Courses -->
      <section id="beginner-courses">
        <h2>Beginner Courses (<?= count($beginnerCourses) ?> Found)</h2>
        <p>Start here if you are new to these subjects.</p>

        <div class="course-grid">
          <?php if (!$beginnerCourses): ?>
            <p>No records found.</p>
          <?php else: ?>
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="course-card">
                <?php if (!empty($course['MainImage'])): ?>
                  <img src="uploads/<?= rawurlencode($course['MainImage']) ?>" alt="<?= htmlspecialchars($course['Title']) ?>" />
                <?php elseif (!empty($course['ImageURL'])): ?>
                  <img src="<?= htmlspecialchars($course['ImageURL']) ?>" alt="<?= htmlspecialchars($course['Title']) ?>" />
                <?php endif; ?>
                <span class="lang-tag"><?= htmlspecialchars($course['SubjectName']) ?> &bull; <?= htmlspecialchars($course['Level']) ?></span>
                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                <p>
                  <label for="tab-courses" class="inline-tab-link">Explore Modules &rarr;</label>
                  &nbsp;|&nbsp;
                  <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                  &nbsp;|&nbsp;
                  <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                </p>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>

      <!-- All Courses -->
      <section id="courses">
        <h2>All Academic Courses &amp; Modules (<?= $totalCourses ?> Available)</h2>
        <p><strong>Subject Areas:</strong> <?= htmlspecialchars($categorySummary) ?></p>
        <?php if ($topHighlights): ?>
          <p>
            <strong>Top Featured Picks:</strong>
            <?= implode(' &amp; ', array_map('htmlspecialchars', array_column($topHighlights, 'Title'))) ?>
          </p>
        <?php endif; ?>

        <!-- Search & Filter Form -->
        <form method="get" action="index.php">
          <input type="search" name="q" placeholder="Search courses..."
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All Levels</option>
            <option value="Beginner" <?= ($filter === 'Beginner') ? 'selected' : '' ?>>Beginner</option>
            <option value="Intermediate" <?= ($filter === 'Intermediate') ? 'selected' : '' ?>>Intermediate</option>
            <option value="Advanced" <?= ($filter === 'Advanced') ? 'selected' : '' ?>>Advanced</option>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <div class="course-grid">
          <?php if (!$courses): ?>
            <p>No records found.</p>
          <?php else: ?>
            <?php foreach ($courses as $course): ?>
              <article class="course-card">
                <?php if (!empty($course['MainImage'])): ?>
                  <img src="uploads/<?= rawurlencode($course['MainImage']) ?>" alt="<?= htmlspecialchars($course['Title']) ?>" />
                <?php elseif (!empty($course['ImageURL'])): ?>
                  <img src="<?= htmlspecialchars($course['ImageURL']) ?>" alt="<?= htmlspecialchars($course['Title']) ?>" />
                <?php endif; ?>
                <span class="lang-tag"><?= htmlspecialchars($course['SubjectName']) ?> &bull; <?= htmlspecialchars($course['Level']) ?></span>
                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                <p>
                  <label for="tab-courses" class="inline-tab-link">Explore Modules &rarr;</label>
                  &nbsp;|&nbsp;
                  <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                  &nbsp;|&nbsp;
                  <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                </p>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Pagination Links -->
        <div class="pagination">
          <?php
            for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
            }
          ?>
        </div>
      </section>

      <!-- Multimedia -->
      <section id="multimedia">
        <h2>Multimedia Lectures</h2>
        <p>Watch recorded demonstrations for your modules.</p>

        <figure>
          <video controls preload="metadata">
            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4" />
            Your browser does not support the HTML5 video tag.
          </video>
          <figcaption>Figure 1: Recorded botanical growth time-lapse for Biology Module 3.</figcaption>
        </figure>
      </section>
    </main>

    <!-- Announcements Sidebar -->
    <aside id="announcements">
      <div class="announcement-box">
        <span class="notice-badge">CAMPUS NOTICE BOARD</span>
        <h2>Academic Announcements</h2>
        <p class="announcement-intro">Stay updated with upcoming deadlines, workshops, and exam schedules.</p>

        <ul class="announcement-list">
          <li>
            <strong>Nov 30 &bull; CS &amp; AI Lab Submission</strong>
            <p>Upload your Computer Science &amp; AI practical assignment to the student portal before 11:59 PM.</p>
          </li>
          <li>
            <strong>Dec 03 &bull; English Writing &amp; Grammar Clinic</strong>
            <p>Join our live peer-review workshop in Hall B to sharpen your academic essay structure and citation skills.</p>
          </li>
          <li>
            <strong>Dec 05 &bull; Extended Library Study Hours</strong>
            <p>The Main Digital Commons and Reading Hall will remain open until midnight through final exam week.</p>
          </li>
          <li>
            <strong>Dec 12 &bull; Fall Final Examinations Begin</strong>
            <p>Check your department timetable and download your examination admit card from the student portal.</p>
          </li>
        </ul>
      </div>

      <!-- Study Materials -->
      <div id="resources" class="sidebar-links">
        <h2>Study Materials &amp; Tutorials</h2>
        <ul>
          <li><label for="tab-courses" class="inline-tab-link">Java &amp; Object-Oriented Programming Notes</label></li>
          <li><label for="tab-courses" class="inline-tab-link">PHP &amp; Backend Fundamentals</label></li>
          <li><label for="tab-courses" class="inline-tab-link">HTML5, CSS3 &amp; JavaScript Reference Guide</label></li>
          <li><a href="#courses">English Grammar &amp; Essay Structure Guide</a></li>
          <li><a href="#multimedia">Academic Citation &amp; Formatting Rules</a></li>
          <li><a href="#multimedia">Midterm Practice Questions</a></li>
        </ul>
      </div>
    </aside>
  </div>

  <!-- Courses View -->
  <div class="layout-container courses-view">
    <main>
      <section class="course-banner">
        <h2>Computer Science, Programming &amp; Web Technologies</h2>
        <p>Explore structured study notes, syntax concepts, and core modules for Java, PHP, HTML, CSS, JavaScript, and Artificial Intelligence.</p>
        <p><label for="tab-home" class="inline-tab-link">&larr; Back to Home Page</label></p>
      </section>

      <!-- Programming Subjects -->
      <section>
        <h2>Programming Languages &amp; Web Development Knowledge</h2>
        <div class="course-grid">
          <!-- Java -->
          <article class="course-card">
            <img src="https://tse2.mm.bing.net/th/id/OIP.hAGxsC_q_pUQUeWveYEX4QHaDJ?r=0&w=800&h=340&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Java Programming" />
            <span class="lang-tag">Backend &amp; OOP</span>
            <h3>Java Programming</h3>
            <p>Java is a class-based, object-oriented language used for enterprise applications, Android apps, and backend systems.</p>
            <ul>
              <li><strong>Core Concepts:</strong> Classes, Objects, Inheritance &amp; Polymorphism</li>
              <li><strong>Data Handling:</strong> Collections Framework, Exception Handling &amp; File I/O</li>
              <li><strong>Syntax Example:</strong> <code>public static void main(String[] args)</code></li>
            </ul>
          </article>

          <!-- PHP -->
          <article class="course-card">
            <img src="https://th.bing.com/th/id/OIP.REA_HuzmfIkqDGpnkdpa1AHaD_?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3" alt="PHP Server-Side Scripting" />
            <span class="lang-tag">Server-Side Web</span>
            <h3>PHP (Hypertext Preprocessor)</h3>
            <p>PHP is a server-side scripting language designed for dynamic web pages, form processing, and database communication.</p>
            <ul>
              <li><strong>Core Concepts:</strong> Variables (<code>$var</code>), Associative Arrays &amp; Functions</li>
              <li><strong>Web Security:</strong> <code>$_POST</code> / <code>$_GET</code> Validation &amp; Sessions</li>
              <li><strong>Database:</strong> Connecting PHP to MySQL with PDO</li>
            </ul>
          </article>

          <!-- HTML -->
          <article class="course-card">
            <img src="https://payilagam.com/wp-content/uploads/2025/06/Html-full-guide-1024x576.png" alt="HTML5 Structure" />
            <span class="lang-tag">Web Structure</span>
            <h3>HTML5 (HyperText Markup Language)</h3>
            <p>HTML defines the semantic structure and content of every webpage using elements for text, links, forms, and media.</p>
            <ul>
              <li><strong>Semantic Tags:</strong> <code>&lt;header&gt;</code>, <code>&lt;nav&gt;</code>, <code>&lt;main&gt;</code>, <code>&lt;article&gt;</code>, <code>&lt;aside&gt;</code></li>
              <li><strong>Multimedia:</strong> Native <code>&lt;video&gt;</code>, <code>&lt;audio&gt;</code>, and <code>&lt;figure&gt;</code></li>
              <li><strong>Accessibility:</strong> Meaningful <code>alt</code> attributes &amp; ARIA labels</li>
            </ul>
          </article>

          <!-- CSS -->
          <article class="course-card">
            <img src="https://blog.openreplay.com/images/twelve-rarely-utilized-css-media-query-features/images/hero.png" alt="CSS3 Styling and Layout" />
            <span class="lang-tag">Styling &amp; Layout</span>
            <h3>CSS3 (Cascading Style Sheets)</h3>
            <p>CSS controls visual presentation, colors, typography, animations, and responsive multi-device page layouts.</p>
            <ul>
              <li><strong>1D Layout:</strong> Flexbox (<code>justify-content</code>, <code>align-items</code>, <code>gap</code>)</li>
              <li><strong>2D Layout:</strong> CSS Grid (<code>grid-template-columns</code>, spanning)</li>
              <li><strong>Responsive Design:</strong> Breakpoints with <code>@media</code> queries</li>
            </ul>
          </article>

          <!-- JavaScript -->
          <article class="course-card">
            <img src="https://tse1.mm.bing.net/th/id/OIP.47VhtoY-nUaNUGQR_6ZtVAHaEK?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="JavaScript Interactivity" />
            <span class="lang-tag">Client &amp; Full-Stack</span>
            <h3>JavaScript (ES6+)</h3>
            <p>JavaScript adds dynamic interactivity, DOM manipulation, event handling, and asynchronous API communication to websites.</p>
            <ul>
              <li><strong>DOM Control:</strong> <code>querySelector()</code>, <code>addEventListener()</code></li>
              <li><strong>Modern Syntax:</strong> Arrow functions, <code>let</code>/<code>const</code>, Destructuring</li>
              <li><strong>Async Data:</strong> Promises, <code>fetch()</code>, and <code>async/await</code></li>
            </ul>
          </article>

          <!-- Artificial Intelligence -->
          <article class="course-card">
            <img src="https://th.bing.com/th/id/OIP.l-LaLApdJabFQ1OfHDBpaAHaDt?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Artificial Intelligence and Machine Learning" />
            <span class="lang-tag">AI &amp; Data Science</span>
            <h3>Artificial Intelligence &amp; Python</h3>
            <p>AI enables machines to learn from data, recognize patterns, process language, and make intelligent decisions.</p>
            <ul>
              <li><strong>Foundations:</strong> Search Algorithms, Logic &amp; Knowledge Representation</li>
              <li><strong>Machine Learning:</strong> Supervised Learning, Regression &amp; Neural Networks</li>
              <li><strong>Applications:</strong> Natural Language Processing &amp; Computer Vision</li>
            </ul>
          </article>
        </div>
      </section>
    </main>
  </div>

  <footer id="footer">
    <div class="footer-grid">
      <div>
        <h3>EduHub Learning Platform</h3>
        <p>Providing open academic resources, tutorials, and multimedia learning tools for students.</p>
      </div>
      <div>
        <h3>Navigation</h3>
        <ul>
          <li><label for="tab-home" class="footer-tab-link">Home</label></li>
          <li><label for="tab-courses" class="footer-tab-link">Courses (CS &amp; AI)</label></li>
          <li><a href="add.php">Add Course</a></li>
          <li><a href="#announcements" onclick="document.getElementById('tab-home').checked = true;">Announcements</a></li>
          <li><a href="#resources" onclick="document.getElementById('tab-home').checked = true;">Study Materials</a></li>
        </ul>
      </div>
      <div>
        <h3>Contact Information</h3>
        <p>Email: <a href="mailto:support@eduhub.edu">support@eduhub.edu</a></p>
        <p>&copy; 2026 EduHub. All rights reserved.</p>
      </div>
    </div>
  </footer>

</body>
</html>