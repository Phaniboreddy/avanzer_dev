
<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['username'])){
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Project Dashboard</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css"/>
</head>
<body class="d-page">
  
  <div class="dashboard">
      <!-- Sidebar -->
       <aside class="sidebar">
      <a href="dashboard.php"><h2 class="logo">AVANZAR</h2></a>
      <nav>
      <ul>
       <li><a href="#">📁 Files</a></li>
       <li><a href="upload.php">⬆️ Uploads</a></li>
       <li><a href="#">👥 Shared</a></li>
       <li><a href="logout.php">⚙️ Logout</a></li>
      </ul>
      </nav>
    </aside>
    <!-- Filter & Add Section -->
  <div class="container">
    <div>
      <h2>Project Dashboard</h2>
      <button class="btn add-btn" id="openFormBtn">Add New</button>
    </div>
    <!-- Filter & Add Section -->
    <form class="filter-section" action="dashboard.php">
      <div class="form-group">
        <label>Date Range:</label>
        <input type="date" id="filterDate" />
        <input type="date" id="endDate" style="margin-top:5px;" />
      </div>

      <div class="form-group">
        <label>Project Name:</label>
        <input type="text" name="pname" id="filterName" placeholder="Enter project name" />
        
      </div>

      <div class="form-group">
        <label>Uploaded By:</label>
        <input type="text" name="uploader" id="filterUploader" placeholder="Enter name" />
      </div>

      <div class="form-group">
        <label>Status:</label>
        <select id="filterStatus">
          <option value="">All</option>
          <option>Completed</option>
          <option>Submitted</option>
          <option>In-Progress</option>
          <option>Deleted</option>
        </select>
      </div>
      <div class="button-group">
        <button class="btn btn-primary" id="searchBtn">Search</button>
        <a class="btn btn-light" href="dashboard.php" id="clearBtn">Clear</a>
      </div>
    </form>

    <table class="data-table" id="projectTable">
      <thead>
        <tr>
          <th>Edit</th>
          <th>Project Name</th>
          <th>Task</th>
          <th>Status</th>
          <th>Uploaded By</th>
          <th>Uploaded Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="tableBody">

      <?php 
      $conditions = [];
      $params = [];

      // DATE RANGE
      $start = $_GET['start'] ?? '';
      $end = $_GET['end'] ?? '';

      if (!empty($start)) {
          // Only start date → >= start
          $conditions[] = "CREATED_DATE >= ?";
          $params[] = $start;

      }
      if (!empty($end)) {
          // Only end date → <= end
          $conditions[] = "CREATED_DATE <= ?";
          $params[] = $end;
      }


      // PROJECT NAME
      if (!empty($_GET['pname'])) {
      $conditions[] = "USER_ID = ?";
      // $params[] = "%".$_GET['pname']."%";
      $params[] = $_GET['pname'];
        }

      // UPLOADER
      if (!empty($_GET['uploader'])) {
      $conditions[] = "EMAIL LIKE ?";
      $params[] = "%".$_GET['uploader']."%";
        }

      // STATUS (example place)
      if (!empty($_GET['status'])) {
      $conditions[] = "STATUS = ?";
      $params[] = $_GET['status'];
        }

      $whereSQL = "";
      if (!empty($conditions)) {
      $whereSQL = " WHERE " . implode(" AND ", $conditions);
        }

      $query = "SELECT USER_ID, USERNAME, PASSWORD, EMAIL, CREATED_DATE, UPDATED_DATE 
              FROM LOGIN $whereSQL";

      $result = sqlsrv_query($conn, $query, $params);

      if($result === false){
        die(print_r(sqlsrv_errors(),true)); 
      }
      while($row = sqlsrv_fetch_array($result,SQLSRV_FETCH_ASSOC)){
      
      ?>
        <tr>
          <td>✏️</td>
          <td><a href="#"><?php echo htmlspecialchars($row['USER_ID']); ?></a></td>
          <td><?php echo htmlspecialchars($row['USERNAME']); ?></td>
          <td><?php echo htmlspecialchars($row['PASSWORD']); ?></td>
          <td><?php echo htmlspecialchars($row['EMAIL']); ?></td>
          <td>
            <?php
              if(!empty($row['CREATED_DATE'])){
                echo $row['CREATED_DATE']->format('Y-m-d h:i:s');
              }else{echo '-';} ?>
          </td>
          <td><a href="delete.php?id=<?php echo $row['USER_ID'];?>" 
          onclick="return confirm('Are you sure you want to delete this record?');" class="delete-link">Delete</a></td>
        </tr>
        <?php }?>
      
      </tbody>
    </table>
  </div>

  <!-- Popup Form -->
  <div class="popup" id="popupForm">
    <div class="popup-content">
      <h3>Add New Project</h3>
      <label>Project Name:</label>
      <input type="text" id="projectName" placeholder="Enter project name" />

      <label>Task:</label>
      <input type="text" id="projectTask" placeholder="Enter task name" />

      <label>Status:</label>
      <select id="projectStatus">
        <option>Completed</option>
        <option>In-Progress</option>
        <option>Submitted</option>
        <option>Deleted</option>
      </select>

      <label>Uploaded By:</label>
      <input type="text" id="projectUploader" placeholder="Enter your name" />

      <label>Uploaded Date:</label>
      <input type="date" id="projectDate" />

      <div class="popup-buttons">
        <button class="btn add-btn" id="saveBtn">Save</button>
        <button class="btn cancel-btn" id="cancelBtn">Cancel</button>
      </div>
    </div>
  </div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
