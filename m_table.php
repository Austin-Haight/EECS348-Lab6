<html>
<head>
<style>
table, th, td{
 border: 1px solid black;
}
</style>
</head>
<body>
<A HREF="index.html">return</A><br><br>
<form action="m_table.php" method="get">
<?php echo 'Number: <input type="text" name="num" value="'.$_GET["num"].'"placeholder="integer"><br>'; ?>
<input type="submit">
</form><br>
<?php
echo '<table>';
for($i=0;$i<=$_GET["num"];$i++){
 echo '<tr>';
 for($j=0;$j<=$_GET["num"];$j++){
  if($i==0){echo '<td>'.$j.'</td>';}
  else if($j==0){echo '<td>'.$i.'</td>';}
  else{echo '<td>'.($i*$j).'</td>';}
 }
 echo '</tr>';
}
echo '</table>';
?>
</body>
</html>
