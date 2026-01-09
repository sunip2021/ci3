<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
  <?php foreach($data1 as $row){ ?>
    <h1>Hello <?php echo $row->name;  ?></h1>
    <?php } ?>
    <br><br>
    <a href="logoutdata" class="btn btn-info" role="button">Log Out</a>
  <a class="btn btn-primary" href="<?php echo base_url().'helloqb/addArticle' ?>" role="button">Add Aricle</a>
  <table class="table">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Address</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th scope="col">Image</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($data as $row){ ?>
    <tr>
      <td><?php echo $row->name; ?></td>
      <td><?php echo $row->address; ?></td>
      <td><?php echo $row->email; ?></td>
      <td><?php echo $row->password; ?></td>
      <td><img src="<?php echo base_url().$row->image; ?>" width="50px" alt="" srcset=""></td>
      <td>
      <?php echo anchor(base_url()."index.php/helloqb/editdata/{$row->id}",'Edit',['class'=>'btn btn-success']); ?>
      <?php echo anchor(base_url()."index.php/helloqb/deletedata/{$row->id}",'Delete',['class'=>'btn btn-danger']); ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  </body>
</html>