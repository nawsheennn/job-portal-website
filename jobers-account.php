<!-- php -->
<?php
// session_start();
include 'connect.php'; 


$name = $phone = '';

if (isset($_SESSION['seeker_id'])) {
    $seeker_id = $_SESSION['seeker_id'];

    $stmt = $conn->prepare("SELECT first_name, last_name, phone FROM JobSeekers WHERE seeker_id = ?");
    $stmt->bind_param("i", $seeker_id);
    $stmt->execute();
    $stmt->bind_result($first_name, $last_name, $phone);
$stmt->fetch();

    
    $stmt->close();
}
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Profile</title>
    <link rel="stylesheet" href="style.css">
    <script>
    const seekerId = <?php echo isset($_SESSION['seeker_id']) ? $_SESSION['seeker_id'] : 'null'; ?>;
</script>


</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <section class="flex">
            <a href="home.html" class="logo" style="font-size: 3.5rem;">Earnbread</a>
            <nav class="navbar">
    <a href="index.html">Home</a>
    <a href="about.html">About Us</a>
    <a href="jobs.html">Jobs</a>
    <?php if (isset($_SESSION['seeker_id'])): ?>
        <a href="job-seeker-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="employers-login.php">Employers</a>
        <a href="jobers-login.php">Login</a>
        <a href="jobers-signup.php">Signup</a>
    <?php endif; ?>
</nav>

            <div class="menu-container">
                <div class="hamburger-menu" onclick="toggleMenu()">
                    ☰
                </div>
                <ul class="menu-list" id="menuList">
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="admin-login.php">Admin</a></li>

                </ul>
            </div>
        </section>
    </header>
    <!-- profile -->
    <section class="profile-container">
        <h1 class="profile-title">Job Seeker Profile</h1>   

        <div class="profile-section">
    <h3>Basic Info</h3>
    <p><strong>First Name:</strong> <span id="first_name-text"><?php echo htmlspecialchars($first_name ?: 'Add first name'); ?></span> <a href="#" onclick="editField('first_name')">Edit</a></p>
   <p><strong>Last Name:</strong> <span id="last_name-text"><?php echo htmlspecialchars($last_name ?: 'Add last name'); ?></span> <a href="#" onclick="editField('last_name')">Edit</a></p>
   <p><strong>Phone:</strong> <span id="phone-text"><?php echo htmlspecialchars($phone ?: 'Add phone'); ?></span> <a href="#" onclick="editField('phone')">Edit</a></p>

</div>
   
<div class="profile-section">
            <h3>Job Preferences</h3>
            <p>Improve job matches by adding preferences.</p>
            <a href="#" class="btn" onclick="openModal('preferences-modal')">Add Preferences</a>
        </div>
         <div class="profile-section">
            <h3>Work Experience</h3>
            <p>78% of people hired have job history listed.</p>
            <a href="#" class="btn" onclick="openModal('experience-modal')">Add Experience</a>
    </div>

        <div class="profile-section">
            <h3>Skills</h3>
            <p>Employers prioritize soft skills.</p>
            <a href="#" class="btn" onclick="openModal('skills-modal')">Add Skills</a>
        </div>

        <div class="profile-section">
            <h3>Education</h3>
            <p>94% of hires have education listed.</p>
            <a href="#" class="btn" onclick="openModal('education-modal')">Add Education</a>
        </div>
    </section>
    
    <footer class="footer">
        <section class="grid">
            <div class="box">
                <h3>Quick Links</h3>
                <a href="home.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">Jobs</a>
            </div>
            <div class="box">
                <h3>Extra Links</h3>
                <a href="employers-login.php">Employers</a>
                <a href="jobers-login.php">Login</a>
                <a href="jobers-signup.php">Signup</a>
            </div>
        </section>
        <div class="credit">&copy; 2025 by <span>Pookie</span> | All rights reserved!</div>
    </footer>
    <!-- Script -->
    <script src="script.js">

    </script>
   
    <!-- Job Preferences Modal -->
<div id="preferences-modal" class="modal">
    <div class="modal-content larger-modal">
        <span class="close" onclick="closeModal('preferences-modal')">&times;</span>
        <h3>Add Job Preferences</h3>

        <div id="preferences-list"></div>

        <form id="preferences-form">
            <div class="form-group">
                <label for="preference">Preference</label>
                <input type="text" id="preference" placeholder="e.g., Web Developer, Remote Jobs" required>
            </div>
            <button type="button" class="btn" onclick="addPreference()">Add Preference</button>
        </form>

        <button class="btn save-btn" onclick="savePreferences()">Save All</button>
    </div>
</div>


<!-- Updated Experience Modal -->
<div id="experience-modal" class="modal">
    <div class="modal-content larger-modal">
        <span class="close" onclick="closeModal('experience-modal')">&times;</span>
        <h3>Add Work Experience</h3>

        <div id="experience-list"></div> 

        <form id="experience-form">
            <div class="form-group">
                <label for="company-name">Company Name</label>
                <input type="text" id="company-name" placeholder="Enter company name" required>
            </div>

            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" id="position" placeholder="Enter job position" required>
            </div>

            <div class="form-group">
                <label for="start-date">Start Date</label>
                <input type="date" id="start-date" required>
            </div>

            <div class="form-group">
                <label for="end-date">End Date</label>
                <input type="date" id="end-date" required>
            </div>

            <button type="button" class="btn" onclick="addExperience()">Add Experience</button>
        </form>

        <button class="btn save-btn" onclick=" saveExperiences()">Save All</button>
    </div>
</div>


<!-- Skills Modal -->
<div id="skills-modal" class="modal">
    <div class="modal-content larger-modal">
        <span class="close" onclick="closeModal('skills-modal')">&times;</span>
        <h3>Add Skills</h3>

        <div id="skills-list"></div>

        <form id="skills-form">
         
            <div class="form-group">
    <label for="skill">Skill</label>
    <input type="text" id="skill" placeholder="Enter a skill" required>
</div>

<div class="form-group">
    <label for="proficiency">Proficiency</label>
    <select id="proficiency" required>
        <option value="">Select proficiency</option>
        <option value="Beginner">Beginner</option>
        <option value="Intermediate">Intermediate</option>
        <option value="Expert">Expert</option>
    </select>
</div>

            <button type="button" class="btn" onclick="addSkill()">Add Skill</button>
        </form>

        <button class="btn save-btn" onclick="saveSkills()">Save All</button>
    </div>
</div>
<!-- Education Modal -->
<div id="education-modal" class="modal">
    <div class="modal-content larger-modal">
        <span class="close" onclick="closeModal('education-modal')">&times;</span>
        <h3>Add Education</h3>

        <div id="education-list"></div> <!-- Container for multiple education entries -->

        <form id="education-form">
    <div class="form-group">
        <label for="institution">Institution Name</label>
        <input type="text" id="institution" placeholder="Enter institution name" required>
    </div>

    <div class="form-group">
        <label for="degree">Degree Type</label>
        <input type="text" id="degree" placeholder="e.g. B.Sc, M.A, etc." required>
    </div>

    <div class="form-group">
    <label for="start-year">Start Year</label>
    <input type="number" id="start-year" placeholder="e.g. 2018" required>
</div>

<div class="form-group">
    <label for="end-year">End Year</label>
    <input type="number" id="end-year" placeholder="e.g. 2022" required>
</div>

<div class="form-group">
    <label for="grade">Grade / CGPA</label>
    <input type="text" id="grade" placeholder="e.g. 3.9 or A+" required>
</div>


    <button type="button" class="btn" onclick="addEducation()">Add Education</button>
</form>


        <button class="btn save-btn" onclick="saveEducation()">Save All</button>
    </div>
</div>

</body>
</html>
