<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <label for="id">Upload ID:</label>
    <input type="file" name="ID" id="id">
    <br></br>
    <input type="submit" value="Register" name="register">
    <br></br>
    <input type="reset" value="Reset">
    <br></br>
    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
    <input type="hidden" name="password" value="<?php echo $password; ?>">
    <input type="hidden" name="name" value="<?php echo $name; ?>">
    <input type="hidden" name="email" value="<?php echo $email; ?>">
    <input type="hidden" name="user_type" value="<?php echo $user_type; ?>">
    <input type="hidden" name="ID" value="<?php echo $_FILES['ID']['name']; ?>">
<input type="hidden" name="submit" value="1">
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
    <input type="hidden" name="action" value="register">
    <input type="hidden" name="form_type" value="registration">
    <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
    
</body>
</html>