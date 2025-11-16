<?php
// Get all files in the current directory
$files = scandir('.');

// Filter out . and .. and directories
$files = array_filter($files, function($file) {
    return !is_dir($file) && $file !== '.' && $file !== '..';
});

// Sort files alphabetically
sort($files);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Files - John Paul Canoy</title>
    <style>
/* Reset and base styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    line-height: 1.6;
    color: #333;
    background-color: #f4f4f4;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Header and Navigation */
header {
    background-color: #2c3e50;
    color: #fff;
    padding: 1rem 0;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 100;
}

nav .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.profile-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

nav h1 {
    font-size: 1.5rem;
}

nav ul {
    display: flex;
    list-style: none;
}

nav ul li {
    margin-left: 2rem;
}

nav a {
    color: #fff;
    text-decoration: none;
    transition: color 0.3s;
}

nav a:hover {
    color: #3498db;
}

/* Files Section */
.files-section {
    padding: 120px 0 80px;
}

.files-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.file-card {
    background-color: #fff;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.file-card h3 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.file-link {
    display: inline-block;
    background-color: #3498db;
    color: #fff;
    padding: 0.8rem 1.5rem;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s;
    margin-top: 1rem;
}

.file-link:hover {
    background-color: #2980b9;
}

/* Footer */
footer {
    background-color: #2c3e50;
    color: #fff;
    text-align: center;
    padding: 2rem 0;
    margin-top: 4rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    nav .container {
        flex-direction: column;
    }

    nav ul {
        margin-top: 1rem;
    }

    nav ul li {
        margin-left: 1rem;
        margin-right: 1rem;
    }

    .files-grid {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="container">
                <div class="profile-section">
                    <div class="profile-picture"></div>
                    <h1>WELCOME TO MY PROFILE</h1>
                </div>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="index.html#about">About</a></li>
                    <li><a href="index.html#personal">Personal Info</a></li>
                    <li><a href="index.html#skills">Skills</a></li>
                    <li><a href="index.html#projects">Projects</a></li>
                    <li><a href="index.html#contact">Contact</a></li>
                    <li><a href="files.php">Files</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <section class="files-section">
        <div class="container">
            <h2>My Files</h2>
            <p>Here are all the files from my project directory. Click on any file to download or view it.</p>

            <div class="files-grid">
                <?php foreach ($files as $file): ?>
                    <?php
                    $filePath = $file;
                    $fileSize = filesize($file);
                    $fileSizeFormatted = $fileSize < 1024 ? $fileSize . ' B' : ($fileSize < 1048576 ? round($fileSize / 1024, 2) . ' KB' : round($fileSize / 1048576, 2) . ' MB');
                    $fileExtension = pathinfo($file, PATHINFO_EXTENSION);
                    $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']);
                    ?>
                    <div class="file-card">
                        <?php if ($isImage): ?>
                            <div class="file-image">
                                <img src="<?php echo htmlspecialchars($file); ?>" alt="<?php echo htmlspecialchars($file); ?>" style="width: 100%; max-width: 200px; height: auto; border-radius: 8px; margin-bottom: 1rem;">
                            </div>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($file); ?></h3>
                        <p><strong>Type:</strong> <?php echo strtoupper($fileExtension); ?></p>
                        <p><strong>Size:</strong> <?php echo $fileSizeFormatted; ?></p>
                        <a href="<?php echo htmlspecialchars($file); ?>" class="file-link" download>Download/View</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; MATSALAB!!</p>
        </div>
    </footer>
</body>
</html>
