function toggleMenu() {
    document.getElementById("menuList").classList.toggle("show-menu");
}


function editField(field) {
    let fieldText = document.getElementById(field + "-text");
    let currentValue = fieldText.textContent.trim();
    
    // Replace text with input field
    fieldText.innerHTML = `<input type="text" id="${field}-input" value="${currentValue}" 
                            onblur="saveField('${field}')">`;
    document.getElementById(`${field}-input`).focus();
}

function saveField(field) {
    let inputField = document.getElementById(field + "-input");
    let newValue = inputField.value.trim();

    if (newValue === "") {
        newValue = `Add ${field}`;
    }

    // Send AJAX request
    fetch('update-profile.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `field=${encodeURIComponent(field)}&value=${encodeURIComponent(newValue)}`
    })
    .then(response => response.text())
    .then(result => {
        if (result === "Success") {
            document.getElementById(field + "-text").textContent = newValue;
        } else {
            alert("Failed to update: " + result);
            document.getElementById(field + "-text").textContent = "Error!";
        }
    })
    .catch(error => {
        console.error("Error:", error);
    });
}
// modal
function openModal(modalId) {
    document.getElementById(modalId).style.display = "block";
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = "none";
}


let preferences = [];
let existingPreferences = []; // To track preferences loaded from database

function addPreference() {
    let pref = document.getElementById("preference").value.trim();
    
    if (pref === "") {
        alert("Please enter a job preference.");
        return;
    }

    // Check if preference already exists (case-insensitive)
    const prefLower = pref.toLowerCase();
    if (!preferences.some(p => p.toLowerCase() === prefLower) && 
        !existingPreferences.some(p => p.toLowerCase() === prefLower)) {
        preferences.push(pref);
        document.getElementById("preferences-list").innerHTML += `<p>${pref}</p>`;
        document.getElementById("preferences-form").reset();
    } else {
        alert("This preference already exists.");
    }
}

function savePreferences() {
    if (preferences.length === 0) {
        alert("Please add at least one preference.");
        return;
    }

    // Filter out preferences that already exist in database
    const newPreferences = preferences.filter(pref => 
        !existingPreferences.some(existing => 
            existing.toLowerCase() === pref.toLowerCase()
        )
    );

    if (newPreferences.length === 0) {
        alert("No new preferences to save.");
        return;
    }

    const formData = new FormData();
    formData.append("seeker_id", seekerId);
    formData.append("preferences", JSON.stringify(newPreferences));

    fetch("save_preferences.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            closeModal("preferences-modal");
            loadPreferences(); // Refresh the list
        }
    })
    .catch(err => {
        console.error("Error saving preferences:", err);
        alert("Error saving preferences.");
    });
}

function loadPreferences() {
    fetch(`load_preferences.php?seeker_id=${seekerId}`)
        .then(res => res.json())
        .then(data => {
            // Store existing preferences for comparison
            existingPreferences = data;
            
            // Clear the preferences array and UI first
            preferences = [];
            document.getElementById("preferences-list").innerHTML = '';
            
            // Populate with loaded preferences
            data.forEach(pref => {
                preferences.push(pref);
                document.getElementById("preferences-list").innerHTML += `<p>${pref}</p>`;
            });
        })
        .catch(err => console.error("Error loading preferences:", err));
}
let experienceData = [];

function addExperience() {
    let companyName = document.getElementById("company-name").value;
    let position = document.getElementById("position").value;
    let startDate = document.getElementById("start-date").value;
    let endDate = document.getElementById("end-date").value;

    if (
        companyName.trim() === "" ||
        position.trim() === "" ||
        startDate.trim() === "" ||
        endDate.trim() === ""
    ) {
        alert("Please fill in all fields.");
        return;
    }

    let entry = { companyName, position, startDate, endDate };
    experienceData.push(entry);
    document.getElementById("experience-list").innerHTML += `
    <p><strong>${companyName}</strong> (${startDate} - ${endDate}) — ${position}</p>
`;


    document.getElementById("experience-form").reset();
}



function saveExperiences() {
    if (experienceData.length === 0) {
        alert("Please add at least one experience entry.");
        return;
    }

    const formData = new FormData();
    formData.append("seeker_id", seekerId);  // Make sure seekerId is globally available
    formData.append("experience", JSON.stringify(experienceData));

    fetch("save_experience.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        experienceData = [];
        loadExperience();  // Reload saved data
        closeModal("experience-modal");
    })
    .catch(err => console.error("Save failed:", err));
}

let educationData = [];

function addEducation() {
    let institution = document.getElementById("institution").value;
    let degree = document.getElementById("degree").value;
    let startYear = document.getElementById("start-year").value;
    let endYear = document.getElementById("end-year").value;
    let grade = document.getElementById("grade").value;

    if (
        institution.trim() === "" ||
        degree.trim() === "" ||
        startYear.trim() === "" ||
        endYear.trim() === "" ||
        grade.trim() === ""
    ) {
        alert("Please fill in all fields.");
        return;
    }

    let entry = { institution, degree, startYear, endYear, grade };
    educationData.push(entry);

    document.getElementById("education-list").innerHTML += `
        <p><strong>${institution}</strong> - ${degree} (${startYear} - ${endYear}) - Grade: ${grade}</p>
    `;

    document.getElementById("education-form").reset();
}


function saveEducation() {
    if (educationData.length === 0) {
        alert("Please add at least one education entry.");
        return;
    }

    const formData = new FormData();
    formData.append("seeker_id", seekerId);
    formData.append("education", JSON.stringify(educationData));

    fetch("save_education.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        educationData = []; // Clear local new entries
        loadEducation(); // Reload all education from server
    })
    .catch(err => console.error(err));

    closeModal("education-modal");
}


let skills = [];
let existingSkills = []; // To track skills loaded from database

function addSkill() {
    let skill = document.getElementById("skill").value.trim();
    let proficiency = document.getElementById("proficiency").value;

    if (skill === "" || proficiency === "") {
        alert("Please enter a skill and select proficiency.");
        return;
    }

    // Check if skill already exists in the current session
    if (!skills.some(s => s.skill.toLowerCase() === skill.toLowerCase() && 
                         s.proficiency === proficiency)) {
        skills.push({ skill, proficiency });
        document.getElementById("skills-list").innerHTML += `<p>${skill} - ${proficiency}</p>`;
        document.getElementById("skills-form").reset();
    } else {
        alert("This skill with the same proficiency already exists.");
    }
}

function saveSkills() {
    if (skills.length === 0) {
        alert("Please add at least one skill.");
        return;
    }

    // Filter out skills that were already in the database
    const newSkills = skills.filter(skillObj => 
        !existingSkills.some(existing => 
            existing.skill_name.toLowerCase() === skillObj.skill.toLowerCase() && 
            existing.proficiency === skillObj.proficiency
        )
    );

    if (newSkills.length === 0) {
        alert("No new skills to save.");
        return;
    }

    // Save only new skills
    Promise.all(newSkills.map(skillObj => {
        const formData = new FormData();
        formData.append("seeker_id", seekerId);
        formData.append("skill", skillObj.skill);
        formData.append("proficiency", skillObj.proficiency);

        return fetch("save_skills.php", {
            method: "POST",
            body: formData
        });
    }))
    .then(() => {
        alert("Skills saved successfully.");
        closeModal("skills-modal");
        loadSkills(); // Refresh the list
    })
    .catch(err => {
        console.error("Error saving skills:", err);
        alert("Error saving some skills.");
    });
}

function loadSkills() {
    fetch(`load_skills.php?seeker_id=${seekerId}`)
        .then(res => res.json())
        .then(data => {
            // Store existing skills for comparison
            existingSkills = data;
            
            // Clear the skills array and UI first
            skills = [];
            document.getElementById("skills-list").innerHTML = '';
            
            // Populate with loaded skills
            data.forEach(skill => {
                skills.push({ 
                    skill: skill.skill_name, 
                    proficiency: skill.proficiency 
                });
                document.getElementById("skills-list").innerHTML += 
                    `<p>${skill.skill_name} - ${skill.proficiency}</p>`;
            });
        })
        .catch(err => console.error("Error loading skills:", err));
}
// Load profile
document.addEventListener("DOMContentLoaded", () => {
    loadExperience();
    loadSkills();
    loadEducation();
    loadPreferences();
});


function loadExperience() {
    fetch(`load_experience.php?seeker_id=${seekerId}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById("experience-list").innerHTML = "";
            data.forEach(exp => {
                document.getElementById("experience-list").innerHTML += `
                    <p><strong>${exp.company_name}</strong> (${exp.start_date} - ${exp.end_date}) — ${exp.role}</p>
                `;
            });
        })
        .catch(err => console.error("Error loading experience:", err));
}


function loadEducation() {
    fetch(`load_education.php?seeker_id=${seekerId}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById("education-list").innerHTML = ""; // clear existing display
            data.forEach(edu => {
                document.getElementById("education-list").innerHTML += `
                    <p><strong>${edu.institution}</strong> - ${edu.degree} (${edu.year_from} - ${edu.year_to}) - Grade: ${edu.grade}</p>
                `;
            });
        })
        .catch(err => console.error("Error loading education:", err));
}






