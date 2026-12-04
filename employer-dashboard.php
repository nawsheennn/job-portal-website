<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        /* Add this new style for the dashboard header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #f8f8f8;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .dashboard-actions {
            display: flex;
            gap: 15px;
        }
        
        .post-job-btn, .logout-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .post-job-btn {
            background-color:rgb(89, 109, 95);
            color: white;
        }
        
        .post-job-btn:hover {
            background-color:rgb(26, 32, 28);
        }
        
        .logout-btn {
            background-color:rgb(153, 132, 131);
            color: white;
        }
        
        .logout-btn:hover {
            background-color:rgb(77, 62, 61);
        }
    </style>
</head>
<body>
    <!-- Add this dashboard header section -->
    <div class="dashboard-header">
        <h1>Employer Dashboard</h1>
        <div class="dashboard-actions">
            <a href="post_a_job.php" class="post-job-btn">
                <span class="material-symbols-outlined">post_add</span>
                Post a Job
            </a>
            <a href="logout.php" class="logout-btn">
                <span class="material-symbols-outlined">logout</span>
                Log Out
            </a>
        </div>
    </div>

<div class="active-job-listing">
    <div class="active-jobs-header">
        <a> Active Jobs </a>
    </div>

    <div class="active-jobs-grid" style="display: grid; grid-template-columns: 1fr 1fr;">


        <?php
        include 'connect.php'; 
        
        
        if (isset($_GET['delete'])) {
            $job_id = intval($_GET['delete']); 
            $sql = "DELETE FROM jobs WHERE job_id = $job_id";

            if (mysqli_query($conn, $sql)) {
                header("Location: employer-dashboard.php"); 
                exit();
            } else {
                echo "Error deleting job: " . mysqli_error($conn);
            }
        }


        $jobs = getJobs($conn);
        if (isset($_GET['archive'])) {
            $job_id = intval($_GET['archive']);
            $sql = "UPDATE jobs SET archived = 1 WHERE job_id = $job_id";

            if (mysqli_query($conn, $sql)) {
                header("Location: employer-dashboard.php");
                exit();
            } else {
                echo "Error archiving job: " . mysqli_error($conn);
            }
        }


        if (mysqli_num_rows($jobs) > 0) {
            while ($row = mysqli_fetch_assoc($jobs)) {
                echo '<div class="active-job">';

                echo '<div class="active-job-title-functions" style="display: flex;">';
                echo '<div class="job-title">' . htmlspecialchars($row["title"]) . '</div>';

                // View icon
                echo '<a href="#job-' . $row["job_id"] . '-modal" class="view-icon">';
                echo '<span class="material-symbols-outlined function-icon">document_search</span>';
                echo '</a>';

                // Delete icon
                echo '<a href="?delete=' . $row["job_id"] . '" class="delete-icon" onclick="return confirm(\'Are you sure you want to delete this job?\')">';
                echo '<span class="material-symbols-outlined function-icon">delete</span>';
                echo '</a>';

                // Archive icon
                echo '<a href="?archive=' . $row["job_id"] . '" class="archive-icon" onclick="return confirm(\'Are you sure you want to archive this job?\')">';
                echo '<span class="material-symbols-outlined function-icon">archive</span>';
                echo '</a>';


                echo '</div>';

                // Popup job details
                echo '<div id="job-' . $row["job_id"] . '-modal" class="job-details">';
                echo '<a href="#" class="close-button">&times;</a>';
                echo '<h3> Job Details for: </h3>';
                echo '<h4>' . htmlspecialchars($row["title"]) . '</h4>';
                echo '<p><strong>Company:</strong><br>' . nl2br(htmlspecialchars($row["company"])) . '</p>';

                echo '<p><strong>Location:</strong> ' . htmlspecialchars($row["location"]) . '</p>';

                echo '<p><strong>Type:</strong> ' . htmlspecialchars($row["job_type"]) . '</p>';
                echo '<p><strong>Salary:</strong> ' . htmlspecialchars($row["salary"]) . '</p>';
                echo '<p><strong>Description:</strong><br>' . nl2br(htmlspecialchars($row["description"])) . '</p>';
                echo '<p><strong>Job Type:</strong><br>' . nl2br(htmlspecialchars($row["job_type"])) . '</p>';
                echo '<p><strong>Job Responsibilities:</strong><br>' . nl2br(htmlspecialchars($row["job_responsibilities"])) . '</p>';
                echo '<p><strong>Required Qualification:</strong><br>' . nl2br(htmlspecialchars($row["required_qualifications"])) . '</p>';

                echo '<p><strong>Skills:</strong><br>' . nl2br(htmlspecialchars($row["skills"])) . '</p>';
                echo '</div>';
                echo '</div>';
            }

        } else {
            echo "<p>No jobs found.</p>";
        }
        ?>

    </div>
</div>

<style>
    body {
        overflow: auto;
    }

    .active-job-listing {
        border-radius: 10px;
        box-shadow: 0px 0px 20px 3px rgba(0, 0, 0, 0.1);
        margin: 10%;
    }

    .active-jobs-header {
        text-align: center;
        padding: 4% 4% 0% 4%;
        font-size: xx-large;
    }

    .active-jobs-header a {
        color: green;
    }

    .active-jobs-header a:hover {
        color: rgb(18, 81, 18);
    }

    .active-jobs-grid {
        padding: 4%;
        row-gap: 50px;
        column-gap: 4%;
    }

    .active-job {
        padding: 5%;
        border: 1px solid rgba(0, 0, 0, 0.25);
    }

    .job-title {
        flex: 7;
    }

    .view-icon,
    .archive-icon,
    .delete-icon {
        flex: 1;
    }

    .active-job-title-functions {
        align-items: center;
    }

    .view-icon,
    .archive-icon,
    .delete-icon {
        padding: 1%;
    }

    .job-title {
        padding: 1% 5% 1% 1%;
    }

    .job-title {
        font-size: x-large;
        font-weight: bold;
        line-height: 30px;
        color: rgb(18, 94, 9);
    }

    .active-job-title-functions {
        height: auto;
        overflow-y: scroll;
    }

    .material-symbols-outlined.function-icon {
        color: rgb(18, 94, 9);
        font-size: xx-large;
    }


    .job-details {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
        overflow-y: auto;
        background-color: white;
        border: 2px solid black;
        padding: 40px;
        z-index: 9999;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.25);
        border-radius: 8px;
    }

    .job-details:target {
        display: block;
        background-color: rgba(255, 255, 255, 0.95);
        border: 2px solid rgb(18, 94, 9);
    }



    .job-details-grid {
        border: 0.5px solid white;
    }

    .job-detail-title,
    .job-detail-value {
        border: 0.5px solid black;
        padding: 12px 15px;
    }

    h3 {
        font-size: 22px;
        color: rgb(18, 94, 9);
        margin: 0px 0px 12px 0px;
    }

    h4 {
        font-size: 20px;
        color: rgb(18, 94, 9);
        margin: 12px 0px 20px 0px;
    }

    .close-button {
        position: absolute;
        right: 10px;
        top: 10px;

        color: rgba(0, 0, 0, 0.8);
        font-size: x-large;
        text-decoration: none;
        z-index: 1000;
    }

    .close-button:hover {
        color: white;
        transform: scale(1.1);
    }


    #archive-modal,
    #delete-modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: rgb(248, 248, 248);
        padding: 30px;
        border: 1px solid black;
    }

    #archive-modal:target,
    #delete-modal:target {
        display: block;
    }

    .yes-archive,
    .yes-delete,
    .no-archive,
    .no-delete {
        background-color: rgb(18, 94, 9);
        color: white;
        padding: 8px 12px;
        border-style: none;
        border-radius: 3px;
    }

    .yes-archive,
    .yes-delete {
        background-color: rgb(18, 94, 9);
        margin-right: 15px;
    }

    .yes-archive a,
    .yes-delete a {
        color: white;
        text-decoration: none;
    }

    .no-archive,
    .no-delete {
        background-color: white;
    }

    .no-archive a,
    .no-delete a {
        color: rgb(18, 94, 9);
        text-decoration: none;
    }



    .new-applications-count {
        padding: 2% 1% 1% 1%;
        font-size: large;
    }

    .accepted-applications-count,
    .rejected-applications-count {
        padding: 1%;
        font-size: larger;
        letter-spacing: 1px;
    }

    .archive-icon {
        flex: 1;
        padding: 1%;
    }
</style>



<div class="archived">
    <div class="active-job-listing">
        <div class="active-jobs-header">
            <a> Archived Jobs </a>
        </div>

        <div class="archive-jobs-grid">

            <?php

            $archived_jobs = getArchivedJobs($conn);

            if ($archived_jobs && mysqli_num_rows($archived_jobs) > 0) {
                while ($row = mysqli_fetch_assoc($archived_jobs)) {
                    echo '<div class="active-job">';

                    echo '<div class="active-job-title-functions">';
                    echo '<div class="job-title">' . htmlspecialchars($row["title"]) . '</div>';

                    
                    echo '<a href="#job-' . $row["job_id"] . '-modal" class="view-icon">';
                    echo '<span class="material-symbols-outlined function-icon">document_search</span>';
                    echo '</a>';

                  
                    echo '<a href="?delete=' . $row["job_id"] . '" class="delete-icon" onclick="return confirm(\'Are you sure you want to delete this archived job?\')">';
                    echo '<span class="material-symbols-outlined function-icon">delete</span>';
                    echo '</a>';

                    echo '</div>';

                    echo '<div id="job-' . $row["job_id"] . '-modal" class="job-details">';
                    echo '<a href="#" class="close-button">&times;</a>';

                    echo '<h3>Archived Job Details:</h3>';
                    echo '<h4>' . htmlspecialchars($row["title"]) . '</h4>';
                    echo '<p><strong>Company:</strong><br>' . nl2br(htmlspecialchars($row["company"])) . '</p>';

                    echo '<p><strong>Location:</strong> ' . htmlspecialchars($row["location"]) . '</p>';

                    echo '<p><strong>Type:</strong> ' . htmlspecialchars($row["job_type"]) . '</p>';
                    echo '<p><strong>Salary:</strong> ' . htmlspecialchars($row["salary"]) . '</p>';
                    echo '<p><strong>Description:</strong><br>' . nl2br(htmlspecialchars($row["description"])) . '</p>';
                    echo '<p><strong>Job Type:</strong><br>' . nl2br(htmlspecialchars($row["job_type"])) . '</p>';
                    echo '<p><strong>Job Responsibilities:</strong><br>' . nl2br(htmlspecialchars($row["job_responsibilities"])) . '</p>';
                    echo '<p><strong>Required Qualification:</strong><br>' . nl2br(htmlspecialchars($row["required_qualifications"])) . '</p>';
                    echo '<p><strong>Skills:</strong><br>' . nl2br(htmlspecialchars($row["skills"])) . '</p>';

                    echo '</div>';

                    echo '</div>';
                }
            } elseif ($archived_jobs === false) {
                echo "<p>Error fetching archived jobs.</p>";
            } else {
                echo "<p>No archived jobs found.</p>";
            }

            ?>

        </div>
    </div>
</div>

<style>
    .archived {
        filter: grayscale(20%) opacity(0.98);
    }

    .archived div,
    .archived a {
        filter: grayscale(20%) opacity(0.98);
    }

    .archive-jobs-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        padding: 4%;
        row-gap: 50px;
        column-gap: 4%;
    }

    .active-job {
        padding: 5%;
        border: 1px solid rgba(0, 0, 0, 0.25);
        border-radius: 8px;
        background-color: #fdfdfd;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .active-job-title-functions {
        display: flex;
        align-items: center;
    }

    .job-title {
        flex: 7;
        font-size: x-large;
        font-weight: bold;
        color: rgb(18, 94, 9);
        padding: 1% 5% 1% 1%;
    }

    .job-details:target {
        display: block;
        position: fixed;
        background-color: rgba(241, 238, 211, 0.85);
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 2px solid white;
        padding: 40px;
    }

    F .view-icon,
    .delete-icon {
        flex: 1;
        padding: 1%;
        cursor: pointer;
    }

    .material-symbols-outlined.function-icon {
        color: rgb(18, 94, 9);
        font-size: xx-large;
    }
</style>
</body>
</html>