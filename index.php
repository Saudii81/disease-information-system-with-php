<?php include 'setting/system.php'; ?>
<?php include 'theme/head.php'; ?>

<!-- Import Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Montserrat', sans-serif;
  background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #333;
}

.container {
  width: 100%;
  max-width: 420px;
  background: #fff;
  border-radius: 15px;
  padding: 40px 35px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  text-align: center;
}

.container h1 {
  font-weight: 600;
  color: #1b5e20;
  margin-bottom: 25px;
}

.form-group {
  text-align: left;
}

label.control-label {
  font-weight: 500;
  color: #333;
}

input.form-control {
  border-radius: 8px;
  border: 1px solid #ccc;
  padding: 10px;
  font-size: 14px;
  transition: all 0.3s ease-in-out;
}

input.form-control:focus {
  border-color: #2e7d32;
  box-shadow: 0 0 5px rgba(46, 125, 50, 0.4);
}

button.btn {
  width: 100%;
  background-color: #2e7d32;
  border: none;
  border-radius: 8px;
  color: #fff;
  font-weight: 600;
  padding: 10px 0;
  margin-top: 10px;
  transition: background-color 0.3s ease-in-out;
}

button.btn:hover {
  background-color: #1b5e20;
}

.alert {
  margin-top: 20px;
  border-radius: 8px;
  font-size: 14px;
}
</style>

<div class="container">
  <h1><?php echo NAME_X; ?></h1>
  <form method="post" autocomplete="off">
    <div class="form-group">
      <label class="control-label">Admin User</label>
      <input type="text" name="username" class="form-control input-sm" required>
    </div>

    <div class="form-group">
      <label class="control-label">Admin Password</label>
      <input type="password" name="password" class="form-control input-sm" required>
    </div>

    <button name="submit" type="submit" class="btn btn-md">Log In</button>
  </form>

  <?php
    if (isset($_POST['submit'])) {
      $username = trim($_POST['username']);
      $password = $_POST['password'];

      $hash = sha1($password);
      $q = $db->query("SELECT * FROM admin WHERE username = '$username' AND password = '$hash' LIMIT 1 ");

      $count = $q->rowCount();
      $rows = $q->fetchAll(PDO::FETCH_OBJ);

      if($count > 0){
        foreach($rows as $row){
          $user_id = $row->id;
          $user = $row->username;

          $_SESSION['id'] = $user_id;
          $_SESSION['user'] = $user;

          header('location: dashboard.php');
        }
      } else {
        $error = 'Incorrect login details';
      }
    }

    if(isset($error)){ ?>
      <div class="alert alert-danger alert-dismissable">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <strong><?php echo $error; ?>.</strong>
      </div>
  <?php } ?>
</div>

<?php include 'theme/foot.php'; ?>
