  <?php
  session_start(); 
  $status = false;
  $insert = false;
  $update = false;
  $delete = false;

  $servername="localhost";
  $username="root";
  $password="";
  $dbname="crud";

  $conn = new mysqli($servername,$username,$password,$dbname);
  
  if ($conn->connect_error){
      die("Connection error: " . $conn->connect_error);
  } 

  if(isset($_GET['delete'])){
    $sno = $_GET['delete'];
    $delete = true;

    $sql = "DELETE FROM `tasks` WHERE `tasks`.`sno` = $sno";
    $res=$conn->query($sql);
    if($res){
        $_SESSION['delete'] = true;
        header("Location: index.php"); // Redirect to same page
        exit(); // Stop script
      }
  }
  if($_SERVER["REQUEST_METHOD"]== "POST"){
    if(isset( $_POST['snoEdit'])){
      $sno = $_POST["snoEdit"];
      $task = $conn->real_escape_string($_POST["taskEdit"]);
      $description = $conn->real_escape_string($_POST["descriptionEdit"]);
      $update = true;

      $sql = "UPDATE `tasks` SET `task` = '$task', `description` = '$description' WHERE `tasks`.`sno` = $sno";
      $res=$conn->query($sql);
      if($res){
        $_SESSION['update'] = true;
        header("Location: index.php"); // Redirect to same page
        exit(); // Stop script
      }
    }
    else{
      $task = $conn->real_escape_string($_POST["task"]);
      $description = $conn->real_escape_string($_POST["description"]);
      $insert = true;
      $sql = "INSERT INTO `tasks` (`task`, `description`) VALUES ('$task', '$description')";
      $res=$conn->query($sql);
      if(!$res){
          
          echo "SQL error " . $conn->error;
        } 
      $status =true;
      $_SESSION['insert'] = true;
      header("Location: index.php"); // Redirect to same page
      exit(); // Stop script
       
      
    }
    
    
  }
  ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="//cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css" rel="stylesheet">
  </head>
  <body>
    <!-- Edit Model -->
<div class="modal" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
      </div>
      <div class="modal-body">
        <form action="index.php" method="POST">
          <input type="hidden" id="snoEdit" name="snoEdit">
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label">Task</label>
          <input name="taskEdit" id="taskEdit" type="text" class="form-control" placeholder="read a book">
              </div>
        <div class="mb-3">
          <label for="exampleFormControlTextarea1" class="form-label">Task Description</label>
          <textarea name="descriptionEdit" id="descriptionEdit" class="form-control" rows="3"></textarea>
        </div>
        </div>
      <div class="modal-footer d-block mr-auto">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Model -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary navbar bg-dark border-bottom border-body" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
<?php
  if($status){
    echo "<div>data inserted</div>";
  }
  ?>
<form action="index.php" method="POST">
<div class="mb-3 container p-5">
  <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Task Title</label>
  <input name="task" type="text" class="form-control" id="exampleFormControlInput1" placeholder="read a book">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Task Description</label>
  <textarea name="description" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
</div>
<button type="submit" class="btn btn-primary">Submit</button>
</div>
</form>
<?php
  if(isset($_SESSION['insert'])){
    echo "<div class='alert alert-success alert-dismissible fade show m-5' role='alert'>
    <strong>Success!</strong> Your note has been inserted successfully
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>
    </button>
  </div>";
  unset($_SESSION['insert']);  // Clear the session variable
  }
  ?>
  <?php
  if(isset($_SESSION['delete'])){
    echo "<div class='alert alert-success alert-dismissible fade show m-5' role='alert'>
    <strong>Success!</strong> Your note has been deleted successfully
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>
    </button>
  </div>";
  unset($_SESSION['delete']);  // Clear the session variable
  }
  ?>
  <?php
  if(isset($_SESSION['update'])){
    echo "<div class='alert alert-success alert-dismissible fade show m-5' role='alert'>
    <strong>Success!</strong> Your note has been updated successfully
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>
    </button>
  </div>";
  unset($_SESSION['update']);  // Clear the session variable
  }
  ?>
<div class="mb-3 container p-5">
    <table class="table table-dark table-striped-columns" id="myTable">
    <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Task</th>
      <th scope="col">Description</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
      $sql2= "SELECT * FROM `tasks`";
      $res = $conn->query($sql2);
      $tno = 1;
      if($res){
        if($res->num_rows>0){
          while($row=$res->fetch_assoc()){
            echo "<tr>".
                  "<th scope='row'>".$tno."</th>".
                          "<td>".$row['task']."</td>".
                          "<td>".$row['description']."</td>".
                          "<td><button type='button' class='delete btn btn-sm btn-danger' id='d".$row['sno']."'>🗑️</button>
                          <button type='button' class='edit btn btn-sm btn-primary' id=".$row['sno'].">🔁</button></td>"
                          ."</tr>";
            $tno += 1;
            }
        }
        else{
          echo "<tr><td colspan='4'>No tasks found</td></tr>";
        }
      }
    ?>
    <
  </tbody>
    </table>
</div>    
      <script>
          edits = document.getElementsByClassName('edit');
          Array.from(edits).forEach((element)=>{
            element.addEventListener('click',(e)=>{ //When clicked, get the table row data
              console.log("edit");
              tr = e.target.parentNode.parentNode; //get table row
              task = tr.getElementsByTagName("td")[0].innerText; //first td
              description = tr.getElementsByTagName("td")[1].innerText; //second td

              taskEdit.value = task; //Fill modal form with this data
              descriptionEdit.value = description;
              snoEdit.value = e.target.id; // get ID from the button
              console.log(e.target.id);
              $('#editModal').modal('toggle');
            })
          })

          deletes = document.getElementsByClassName('delete');
          Array.from(deletes).forEach((element)=>{
            element.addEventListener('click',(e)=>{ //When clicked, get the table row data
              console.log("delete");
              sno = e.target.id.substr(1,); // substr is used because del button id starts with d...

              if(confirm("del or not?")){
                console.log("Deleted");
                window.location = `/crud/index.php?delete=${sno}`;
              }
              else{
                console.log("Unchanged");
              }
            })
          })

      </script>
      <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="//cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script>$(document).ready( function (){
        $('#myTable').DataTable();
      });
  </script>
  </body>
</html>