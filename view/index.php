<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/cv/asset/css/style.css">
    <title>Document</title>
</head>
<body>

    <div class="container">
        <aside>
            <div class="photo-upload" id="photoPreview"></div>
            <label class="upload-label" for="photo">Click to upload photo</label>
            <input type="file" id="photo" name="photo" accept="image/*" class="upload">
         </aside>

        <main>
            <form id="cvForm" action="/cv/view/display.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="photo_data" id="photoData" value="">

                <div class="personalinfo">
                    <h3>Personal Information</h3>
                    <input type="text" name="job_title" placeholder="Job Title" required>
                    <div>
                        <input type="text" name="firstname" placeholder="First Name" required>
                        <input type="text" name="lastname" placeholder="Last Name" required>
                    </div>
                    <div>
                        <input type="email" name="email" placeholder="Email Address" required>
                        <input type="tel" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div>
                        <input type="date" name="date_of_birth" placeholder="Date of Birth">
                    </div>
                    <div>
                        <input type="text" name="street" placeholder="Street Address">
                    </div>
                    <div>
                        <input type="text" name="city" placeholder="City">
                        <input type="text" name="zip_code" placeholder="Zip Code">
                    </div>
                </div>

                <div class="summary">
                    <h3>Professional Summary</h3>
                    <textarea name="summary" placeholder="Write a short professional summary about yourself..." rows="4"></textarea>
                </div>

                <div class="education">
                    <h3>Education</h3>
                    <input type="text" name="degree" placeholder="Degree (e.g. Bachelor of Science in Information Technology)">
                    <input type="text" name="university" placeholder="University / School Name">
                    <input type="text" name="grad_year" placeholder="Graduation Year">
                </div>

                <div class="skill">
                    <h3>Skills</h3>
                    <div class="skillcontainer" id="skillsContainer">
                        <input type="text" name="skills[]" placeholder="Enter your skills">
                    </div>
                    <button type="button" id="addSkill">+ Add Another Skill</button>
                </div>
                
                <button type="submit" class="submit-btn">
                    Generate My Cv
                </button>
            </form>
        </main>

    <div id="loadingOverlay" class="loading-overlay" aria-live="polite" style="display:none;">
        <div class="loading-box">
            <img src="/cv/asset/assets/meme.png" onerror="this.src='/cv/asset/assets/image.png'" alt="Loading meme" class="loading-image" width="160" height="160">
            <div class="loading-text">Loading your CV…</div>
            <div class="loading-subtext">Please wait, this may take up to 3 seconds...</div>
        </div>
    </div>

    <script src="/cv/asset/css/script.js"></script>
    <script>
        document.getElementById('photo').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '8px';
                    const container = document.querySelector('.photo-upload');
                    container.innerHTML = '';
                    container.appendChild(img);
                    document.querySelector('.upload-label').textContent = 'Photo uploaded - Click to change';
                };
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('cvForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const loadingOverlay = document.getElementById('loadingOverlay');
            const photoInput = document.getElementById('photo');
            const photoData = document.getElementById('photoData');

            if (loadingOverlay) {
                loadingOverlay.style.display = 'flex';
            }

            const submitAfterDelay = () => {
                setTimeout(function() {
                    document.getElementById('cvForm').submit();
                }, 3000);
            };

            if (photoInput.files && photoInput.files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoData.value = e.target.result;
                    submitAfterDelay();
                };
                reader.readAsDataURL(photoInput.files[0]);
            } else {
                submitAfterDelay();
            }
        });

        // Add another skill (safe fallback if external script load fails)
        const addSkillBtn = document.getElementById('addSkill');
        if (addSkillBtn) {
            addSkillBtn.addEventListener('click', function() {
                const container = document.getElementById('skillsContainer');
                if (container) {
                    const newInput = document.createElement('input');
                    newInput.type = 'text';
                    newInput.name = 'skills[]';
                    newInput.placeholder = 'Enter your skill';
                    container.appendChild(newInput);
                }
            });
        }
    </script>
</body>
</html>