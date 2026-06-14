```php
<?php

include '../auth.php';

$id = $_GET['id'];

mysqli_query(
$conn,
"UPDATE loans
SET status='rejected'
WHERE id='$id'"
);

header("Location:index.php");
exit();
?>
```
