<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Handle Photo Upload
$photo_path = '';
$upload_dir = realpath(__DIR__ . '/../asset/uploads');
$upload_url = '/cv/asset/uploads';

if (!$upload_dir) {
    $upload_dir = __DIR__ . '/../asset/uploads';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
}

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($file_ext, $allowed)) {
        $new_name = 'photo_' . time() . '.' . $file_ext;
        $target = rtrim($upload_dir, '/\\') . DIRECTORY_SEPARATOR . $new_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo_path = $upload_url . '/' . $new_name;
        }
    }
}


if (!$photo_path && !empty($_POST['photo_data'])) {
    $photo_data = trim($_POST['photo_data']);
    if (strpos($photo_data, 'data:image/') === 0) {
        $photo_path = $photo_data;
    }
}

$job_title   = htmlspecialchars($_POST['job_title'] ?? '');
$firstname   = htmlspecialchars($_POST['firstname'] ?? '');
$lastname    = htmlspecialchars($_POST['lastname'] ?? '');
$email       = htmlspecialchars($_POST['email'] ?? '');
$phone       = htmlspecialchars($_POST['phone'] ?? '');
$date_of_birth = htmlspecialchars($_POST['date_of_birth'] ?? '');
$street      = htmlspecialchars($_POST['street'] ?? '');
$city        = htmlspecialchars($_POST['city'] ?? '');
$zip_code    = htmlspecialchars($_POST['zip_code'] ?? '');
$summary     = nl2br(htmlspecialchars($_POST['summary'] ?? ''));
$degree      = htmlspecialchars($_POST['degree'] ?? '');
$university  = htmlspecialchars($_POST['university'] ?? '');
$grad_year   = htmlspecialchars($_POST['grad_year'] ?? '');

$skills = isset($_POST['skills']) && is_array($_POST['skills']) 
          ? array_filter(array_map('htmlspecialchars', $_POST['skills'])) 
          : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $firstname . ' ' . $lastname; ?> - CV</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .cv-container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            border-radius: 12px;
            display: flex;
        }
        .cv-sidebar {
            width: 320px;
            background: linear-gradient(135deg, #727772, #affbc0);
            color: black;
            padding: 40px 25px;
            text-align: center;
        }
        .cv-main {
            flex: 1;
            padding: 50px 45px;
            color: #2c502e;
        }
        .cv-photo {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid rgba(255,255,255,0.9);
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .cv-name {
            font-size: 2.1rem;
            margin: 15px 0 5px;
            font-weight: 700;
        }
        .cv-job {
            font-size: 1.25rem;
            opacity: 0.95;
            margin-bottom: 25px;
        }
        h2 {
            color: #000000;
            border-bottom: 3px solid #92e7b5;
            padding-bottom: 8px;
            margin-top: 35px;
        }
        .skill-tag {
            display: inline-block;
            background: #ecf0f1;
            color: #a7e1ae;
            padding: 6px 14px;
            margin: 4px 6px 4px 0;
            border-radius: 30px;
            font-size: 0.95rem;
        }
        @media print {
            body { background: white; }
            .cv-container { box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <!-- Sidebar -->
        <div class="cv-sidebar">
            <?php if ($photo_path): ?>
                <img src="<?php echo $photo_path; ?>" alt="Profile Photo" class="cv-photo">
            <?php else: ?>
                <div style="width:180px;height:180px;background:#34495e;margin:0 auto 20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:60px;">👤</div>
            <?php endif; ?>

            <div class="cv-name"><?php echo $firstname . ' ' . $lastname; ?></div>
            <div class="cv-job"><?php echo $job_title; ?></div>

            <div style="text-align:left; margin-top:40px; font-size:0.95rem; line-height:1.7;">
                <strong>Email:</strong> <?php echo $email; ?><br>
                <strong>Phone:</strong> <?php echo $phone; ?><br>
                <?php if ($date_of_birth): ?>
                    <strong>Date of Birth:</strong> <?php echo date('F j, Y', strtotime($date_of_birth)); ?><br>
                <?php endif; ?>
                <?php if ($street || $city): ?>
                    <strong>Address:</strong><br>
                    <?php echo $street; ?><br>
                    <?php echo $city . ($zip_code ? ' ' . $zip_code : ''); ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main Content -->
        <div class="cv-main">
            <?php if ($summary): ?>
                <h2>Professional Summary</h2>
                <p style="line-height:1.7; font-size:1.05rem;"><?php echo $summary; ?></p>
            <?php endif; ?>

            <?php if ($degree || $university): ?>
                <h2>Education</h2>
                <p><strong><?php echo $degree; ?></strong></p>
                <p><?php echo $university; ?> <?php echo $grad_year ? '— ' . $grad_year : ''; ?></p>
            <?php endif; ?>

            <?php if (!empty($skills)): ?>
                <h2>Skills</h2>
                <div>
                    <?php foreach ($skills as $skill): ?>
                        <?php if (trim($skill) !== ''): ?>
                            <span class="skill-tag"><?php echo trim($skill); ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>


        </div>
    </div>
</body>
</html>