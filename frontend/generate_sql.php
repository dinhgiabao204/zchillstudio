<?php
$hash = password_hash('123456', PASSWORD_DEFAULT);
$query = "INSERT INTO `admins` (`username`, `email`, `password`, `role`) VALUES ('giabaoadmin123', 'giabaoadmin123@zchillstudio.com', '$hash', 'super_admin');";
file_put_contents('sql_query.txt', $query);
echo "SQL query generated successfully! You can close this tab now.";
?>
