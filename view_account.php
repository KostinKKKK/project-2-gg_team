<?php
include 'model_account.php';
?>

<h2>Here you can edit your profile</h2>
<form action="profile.php" method = "GET">
    Name <input type="text" name = "realname" value="<?php print ($row['realname']); ?>"><br>
    Bio <input type="text" name = "bio" value="<?php print ($row['bio']); ?>"><br>
    <input type="submit" value="Save Changes">
</form>