<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Team Profiles</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="title">
        <h1>GROUP PAGE SETUP</h1>
        <p>Submit Members via POST Method</p>
    </div>

    <div class="form-container">
        <form action="display.php" method="POST">
            
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required placeholder="Input Full Name">
            </div>

            <div class="form-group">
                <label for="role">Member Role/Number:</label>
                <input type="text" id="role" name="role" required placeholder="Input Member or Leader">
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" required placeholder="Input Age">
            </div>

            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" required placeholder="Input Location">
            </div>

            <div class="form-group">
                <label for="image">Profile Image Filename:</label>
                <input type="text" id="image" name="image" required placeholder="Input Profile Image Filename: Surname.jpg">
            </div>

            <button type="submit" class="submit-btn">Render Group Page</button>
        </form>
    </div>

</body>

</html>