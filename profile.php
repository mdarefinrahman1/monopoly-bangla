<?php session_start(); ?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <title>প্রোফাইল - বাংলাদেশি মনোপলি</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body style="justify-content: flex-start; align-items: center; padding-top: 40px;">
  <div class="modal" style="max-width:500px; margin:auto;">
    <?php if(isset($_SESSION['username'])): ?>
      <h2>স্বাগতম, <?php echo $_SESSION['username']; ?>!</h2>
      <p>XP: <?php echo $_SESSION['xp']; ?> (লেভেল <?php echo calculateLevel($_SESSION['xp']); ?>)</p>
      <p>র‌্যাঙ্ক: <?php echo $_SESSION['rank']; ?></p>
      <p>স্থায়ী ব্যালেন্স: ৳<?php echo $_SESSION['balance']; ?></p>
      <p><a href="logout.php">লগআউট</a></p>
    <?php else: ?>
      <p>দয়া করে আগে লগইন করুন।</p>
      <a href="index.php">হোম পেজে যান</a>
    <?php endif; ?>
  </div>
</body>
</html>
<?php
function calculateLevel($xp) {
  $lvl = 1;
  while ($xp >= $lvl * 200) { $xp -= $lvl * 200; $lvl++; }
  return $lvl;
}
?>