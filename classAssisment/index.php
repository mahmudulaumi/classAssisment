<?php include 'db.php';
    function getAllBooks(){
        global $connect;
        $query = "SELECT * FROM Books";
        $run = mysqli_query($connect,$query);
        return mysqli_fetch_all($run,true);
    }
    function getAllMember(){
        global $connect;
        $query = "SELECT * FROM `Members`";
        $run = mysqli_query($connect,$query);
        return mysqli_fetch_all($run,true);
    }
    $allMembers = getAllMember();
    $allBooks= getAllBooks();

    if (isset($_POST['createBorrow'])) {
        global $connect;
        $id1 = $_POST['memid'];
        $id2 = $_POST['bookid'];
        $query = "INSERT INTO Borrow (BookID, MemberID) VALUES ('$id2','$id1')";
        mysqli_query($connect,$query);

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
    <h1>ALL books</h1>
    <table border='1'>
        <tr>
            <th>BookID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>action</th>
        </tr>
        <?php foreach($allBooks as $book): ?>
        <tr>
            <th><?=$book['BookID']?></th>
            <th><?=$book['Title']?></th>
            <th><?=$book['Author']?></th>
            <th><?=$book['Price']?></th>

        </tr>
        <?php  endforeach;?>
    </table>
    <h1>ALL Members</h1>
    <table border='1'>
        <tr>
            <th>MemberID</th>
            <th>Title</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php foreach($allMembers as $mem): ?>
        <tr>
            <th><?=$mem['MemberID']?></th>
            <th><?=$mem['Name']?></th>
            <th><?=$mem['Email']?></th>
            <th><a href="indevisualBorrowlist.php?id=<?=$mem['MemberID']?>">get borrowed list</a></th>
        </tr>
        <?php  endforeach;?>
    </table>
    <h1>Create borrow</h1>
    <form method="POST">
        <input type='number' name='memid' placeholder="Give user id" >
        <input type='number' name='bookid'placeholder="Give book id">
        <button type='submit' name='createBorrow'>Create</button>
    </form>
</body>
</html>