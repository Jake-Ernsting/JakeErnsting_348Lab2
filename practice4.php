@'
<?php
function clean_int($key, $default=10){
  if(!isset($_GET[$key])) return $default;
  $v = intval($_GET[$key]);
  if($v < 1) $v = 1;
  if($v > 50) $v = 50;
  return $v;
}
$n = clean_int('n', 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Practice 4: PHP Multiplication Table</title>
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin:2rem; }
    form { margin-bottom:1rem; }
    table { border-collapse: collapse; }
    th, td { border:1px solid #555; padding:6px 10px; text-align:right; }
    th { background:#f0f0f0; }
    caption { text-align:left; font-weight:600; margin-bottom:.5rem; }
  </style>
</head>
<body>
  <h1>PHP Multiplication Table</h1>
  <form method="get" action="">
    <label>Enter a number (1–50):
      <input type="number" name="n" min="1" max="50" value="<?php echo htmlspecialchars($n); ?>">
    </label>
    <button type="submit">Generate</button>
  </form>

  <table>
    <caption>1 × 1 through <?php echo $n; ?> × <?php echo $n; ?></caption>
    <thead>
      <tr>
        <th>&times;</th>
        <?php for($c=1;$c<=$n;$c++): ?>
          <th><?php echo $c; ?></th>
        <?php endfor; ?>
      </tr>
    </thead>
    <tbody>
      <?php for($r=1;$r<=$n;$r++): ?>
        <tr>
          <th><?php echo $r; ?></th>
          <?php for($c=1;$c<=$n;$c++): ?>
            <td><?php echo $r*$c; ?></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>
</body>
</html>
'@ | Set-Content -Encoding UTF8 practice4.php
