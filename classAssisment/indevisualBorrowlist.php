<?php include 'db.php';
    if(isset($_GET['id'])){
        global $connect;
        $id = $_GET['id'];
        $query = "SELECT * FROM `Members` WHERE `MemberID`='$id'";
        $result = mysqli_query($connect,$query);
        $data= mysqli_fetch_assoc($result);
    
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>borrowed list for <?=$data['Name']?></h1>

    <table border='1'>
        <tr>
            <th>ID</th>
            <th>time of borrow</th>
        </tr>
        <?php 
        function getAllMember(){
        global $connect;
        $id = $_GET['id'];
        $query = "SELECT * FROM `Borrow` WHERE `MemberID`='$id'";
        $run = mysqli_query($connect,$query);
        return mysqli_fetch_all($run,true);
    }
    $allMembers = getAllMember();
        foreach($allMembers as $book): ?>
        <tr>
            <td><?=$book['BorrowID']?></td>
            <td><?=$book['BorrowDate']?></td>
        </tr>
        <?php  endforeach;?>
    </table>


    
</body>
</html>