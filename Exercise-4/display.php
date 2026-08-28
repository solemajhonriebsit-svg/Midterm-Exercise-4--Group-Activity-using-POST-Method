<?php
$members = [];

if (isset($_POST['existing_members']) && !empty($_POST['existing_members'])) {
    $members = json_decode($_POST['existing_members'], true);
}

if (isset($_POST['delete_index'])) {
    $index_to_delete = (int)$_POST['delete_index'];
    if (array_key_exists($index_to_delete, $members)) {
        unset($members[$index_to_delete]);
        $members = array_values($members);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name']) && !empty($_POST['name'])) {
    $new_member = [
        "name"     => htmlspecialchars($_POST['name'] ?? ''),
        "role"     => htmlspecialchars($_POST['role'] ?? ''),
        "age"      => htmlspecialchars($_POST['age'] ?? ''),
        "location" => htmlspecialchars($_POST['location'] ?? ''),
        "image"    => htmlspecialchars($_POST['image'] ?? 'default.jpg')
    ];
    
    $members[] = $new_member;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Profile</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="title">
        <h1>GROUP PAGE</h1>
        <p>Our Group Members</p>
    </div>

    <div class="grid">
        <?php foreach ($members as $index => $member): ?>
            <div class="member">
                <img src="<?php echo $member['image']; ?>" alt="<?php echo $member['name']; ?>">
                <div class="member-info">
                    <div class="name">
                        <?php echo $member['name']; ?>
                    </div>
                    <div class="info">
                        <?php echo $member['role']; ?>
                    </div>
                    <div class="info">
                        Age: <?php echo $member['age']; ?>
                    </div>
                    <div class="info">
                        Location: <?php echo $member['location']; ?>
                    </div>

                    <form action="display.php" method="POST" class="delete-form">
                        <input type="hidden" name="existing_members" value="<?php echo htmlspecialchars(json_encode($members)); ?>">
                        <input type="hidden" name="delete_index" value="<?php echo $index; ?>">
                        <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this member?');">
                            Delete Member
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="add-member-container">
        <h2>+ Add Another Member</h2>
        <form action="display.php" method="POST">
            
            <input type="hidden" name="existing_members" value="<?php echo htmlspecialchars(json_encode($members)); ?>">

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

            <button type="submit" class="submit-btn">Add Member to Group</button>
        </form>
    </div>

</body>

</html>